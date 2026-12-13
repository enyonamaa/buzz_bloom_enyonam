<?php
// classes/order_class.php
// Database functions for orders and payments.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/order_controller.php (payments group)
// Independently developed: same as controllers/order_controller.php (payments group)

require_once __DIR__ . '/db_class.php';

class order_class extends db_connection
{
    // Create an order with its drinks
    public function create_order($customer_id, $guest, $invoice_no, $total, $items, $delivery)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $guest_name  = $guest['name'] ?? null;
        $guest_email = $guest['email'] ?? null;
        $guest_key   = $guest['key'] ?? null;
        $delivery_fee = number_format($delivery['fee'], 2, '.', '');

        mysqli_begin_transaction($this->db);

        $stmt = mysqli_prepare($this->db,
            "INSERT INTO buzz_orders (customer_id, guest_name, guest_email, guest_key,
                                      invoice_no, order_date, order_total, order_status,
                                      delivery_area, delivery_address, delivery_phone, delivery_fee)
             VALUES (?, ?, ?, ?, ?, CURDATE(), ?, 'pending', ?, ?, ?, ?)");
        if (!$stmt) {
            mysqli_rollback($this->db);
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'isssssssss', $customer_id, $guest_name, $guest_email, $guest_key, $invoice_no, $total,
            $delivery['area_name'], $delivery['address'], $delivery['phone'], $delivery_fee);
        $ok = mysqli_stmt_execute($stmt);
        $order_id = mysqli_insert_id($this->db);
        mysqli_stmt_close($stmt);

        if (!$ok) {
            mysqli_rollback($this->db);
            return false;
        }

        $stmt = mysqli_prepare($this->db,
            'INSERT INTO buzz_orderdetails (order_id, product_id, qty, unit_price) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            mysqli_rollback($this->db);
            return false;
        }
        foreach ($items as $item) {
            mysqli_stmt_bind_param($stmt, 'iiis', $order_id, $item['product_id'], $item['qty'], $item['product_price']);
            if (!mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_rollback($this->db);
                return false;
            }
        }
        mysqli_stmt_close($stmt);

        mysqli_commit($this->db);
        return $order_id;
    }

    // Get an order by its reference
    public function get_order_by_ref($invoice_no)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT o.order_id, o.customer_id, o.guest_key, o.invoice_no, o.order_date, o.order_total, o.order_status,
                    o.delivery_area, o.delivery_address, o.delivery_phone, o.delivery_fee,
                    COALESCE(c.customer_name, o.guest_name) AS customer_name,
                    COALESCE(c.customer_email, o.guest_email) AS customer_email,
                    p.payment_ref, p.payment_date, p.amt AS payment_amount
             FROM buzz_orders o
             LEFT JOIN buzz_customer c ON c.customer_id = o.customer_id
             LEFT JOIN buzz_payment p ON p.order_id = o.order_id
             WHERE o.invoice_no = ?
             LIMIT 1',
            's', [$invoice_no]);
        return $rows ? $rows[0] : false;
    }

    // All orders, optionally filtered by status
    public function get_all_orders($status)
    {
        $sql = 'SELECT o.order_id, o.customer_id, o.invoice_no, o.order_date, o.order_total, o.order_status,
                       o.delivery_area, o.delivery_address, o.delivery_phone, o.delivery_fee,
                       COALESCE(c.customer_name, o.guest_name) AS customer_name,
                       COALESCE(c.customer_email, o.guest_email) AS customer_email
                FROM buzz_orders o
                LEFT JOIN buzz_customer c ON c.customer_id = o.customer_id';
        if ($status !== '') {
            $rows = $this->db_prepared_fetch_all($sql . ' WHERE o.order_status = ? ORDER BY o.order_id DESC', 's', [$status]);
        } else {
            $rows = $this->db_prepared_fetch_all($sql . ' ORDER BY o.order_id DESC', '', []);
        }
        return $rows ? $rows : [];
    }

    // The drinks in an order
    public function get_order_items($order_id)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT d.product_id, d.qty, d.unit_price, (d.unit_price * d.qty) AS subtotal,
                    p.product_title, p.alcohol_level, p.volume_ml
             FROM buzz_orderdetails d
             JOIN buzz_products p ON p.product_id = d.product_id
             WHERE d.order_id = ?
             ORDER BY p.product_title',
            'i', [$order_id]);
        return $rows ? $rows : [];
    }

    // Mark the order as paid and save the payment
    public function record_payment($order, $amount, $currency, $payment_ref)
    {
        if (!$this->db_connect()) {
            return false;
        }

        mysqli_begin_transaction($this->db);

        $stmt = mysqli_prepare($this->db,
            "UPDATE buzz_orders SET order_status = 'paid' WHERE order_id = ? AND order_status = 'pending'");
        if (!$stmt) {
            mysqli_rollback($this->db);
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'i', $order['order_id']);
        mysqli_stmt_execute($stmt);
        $changed = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        // Already paid
        if ($changed !== 1) {
            mysqli_rollback($this->db);
            return $this->get_order_status($order['order_id']) === 'paid';
        }

        $stmt = mysqli_prepare($this->db,
            'INSERT INTO buzz_payment (amt, customer_id, order_id, currency, payment_ref, payment_date)
             VALUES (?, ?, ?, ?, ?, CURDATE())');
        if (!$stmt) {
            mysqli_rollback($this->db);
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'siiss', $amount, $order['customer_id'], $order['order_id'], $currency, $payment_ref);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok && $order['customer_id'] !== null) {
            $stmt = mysqli_prepare($this->db, 'DELETE FROM buzz_cart WHERE customer_id = ?');
            $ok = $stmt && mysqli_stmt_bind_param($stmt, 'i', $order['customer_id']) && mysqli_stmt_execute($stmt);
            if ($stmt) {
                mysqli_stmt_close($stmt);
            }
        }

        if (!$ok) {
            mysqli_rollback($this->db);
            return false;
        }

        mysqli_commit($this->db);
        return true;
    }

    private function get_order_status($order_id)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT order_status FROM buzz_orders WHERE order_id = ?', 'i', [$order_id]);
        return $rows ? $rows[0]['order_status'] : null;
    }
}
