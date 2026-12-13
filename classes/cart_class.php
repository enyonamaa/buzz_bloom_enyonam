<?php
// classes/cart_class.php
// Database functions for the cart.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/cart_controller.php (cart group)
// Independently developed: same as controllers/cart_controller.php (cart group)

require_once __DIR__ . '/db_class.php';

class cart_class extends db_connection
{
    // Maximum quantity of one drink
    const MAX_QTY = 99;

    // Add a drink to a customer's cart, or increase its quantity
    public function add_to_cart($customer_id, $product_id, $qty, $ip)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = 'INSERT INTO buzz_cart (product_id, customer_id, ip_add, qty)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE qty = LEAST(qty + ?, ' . self::MAX_QTY . ')';
        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'iisii', $product_id, $customer_id, $ip, $qty, $qty);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Change the quantity of a drink
    public function update_cart_qty($customer_id, $product_id, $qty)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'UPDATE buzz_cart SET qty = ? WHERE customer_id = ? AND product_id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'iii', $qty, $customer_id, $product_id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Remove a drink from the cart
    public function remove_from_cart($customer_id, $product_id)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'DELETE FROM buzz_cart WHERE customer_id = ? AND product_id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ii', $customer_id, $product_id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // One drink in the cart
    public function get_cart_item($customer_id, $product_id)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT product_id, qty FROM buzz_cart WHERE customer_id = ? AND product_id = ? LIMIT 1',
            'ii', [$customer_id, $product_id]);
        return $rows ? $rows[0] : false;
    }

    // All drinks in the customer's cart
    public function get_cart_items($customer_id)
    {
        $sql = 'SELECT c.product_id, c.qty, p.product_title, p.product_price, p.product_image,
                       p.volume_ml, p.is_active, p.is_alcoholic, p.alcohol_level, (p.product_price * c.qty) AS subtotal
                FROM buzz_cart c
                JOIN buzz_products p ON p.product_id = c.product_id
                WHERE c.customer_id = ?
                ORDER BY c.added_at ASC, c.cart_id ASC';
        $rows = $this->db_prepared_fetch_all($sql, 'i', [$customer_id]);
        return $rows ? $rows : [];
    }

    // The same, for a guest's cart
    public function get_guest_cart_items($qtys)
    {
        if (!$qtys) {
            return [];
        }

        $ids = array_map('intval', array_keys($qtys));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->db_prepared_fetch_all(
            "SELECT product_id, product_title, product_price, product_image, volume_ml, is_active, is_alcoholic, alcohol_level
             FROM buzz_products WHERE product_id IN ($marks)",
            str_repeat('i', count($ids)), $ids);

        $by_id = [];
        foreach ($rows ?: [] as $row) {
            $by_id[$row['product_id']] = $row;
        }

        $items = [];
        foreach ($qtys as $id => $qty) {
            if (!isset($by_id[$id])) {
                continue;
            }
            $row = $by_id[$id];
            $row['qty'] = (int) $qty;
            // Work in pesewas to avoid rounding errors
            $pesewas = (int) round(((float) $row['product_price']) * 100) * $row['qty'];
            $row['subtotal'] = number_format($pesewas / 100, 2, '.', '');
            $items[] = $row;
        }
        return $items;
    }

    // Number of drinks in the cart
    public function get_cart_count($customer_id)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT COALESCE(SUM(qty), 0) AS n FROM buzz_cart WHERE customer_id = ?', 'i', [$customer_id]);
        return $rows ? (int) $rows[0]['n'] : 0;
    }
}
