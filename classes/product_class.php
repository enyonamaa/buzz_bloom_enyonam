<?php
// classes/product_class.php
// Database functions for drinks.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as classes/db_class.php (database classes)
// Independently developed: same as classes/db_class.php (database classes)

require_once __DIR__ . '/db_class.php';

class product_class extends db_connection
{
    // Add a drink
    public function add_product($p, $image)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = 'INSERT INTO buzz_products
                    (product_cat, product_title, product_price, product_desc,
                     product_image, product_keywords, is_alcoholic, alcohol_level, volume_ml)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        // Price is saved as a string to keep it exact
        mysqli_stmt_bind_param($stmt, 'isssssisi',
            $p['cat'], $p['title'], $p['price'], $p['desc'],
            $image, $p['keywords'], $p['alcoholic'], $p['level'], $p['volume']);

        $ok = mysqli_stmt_execute($stmt);
        $id = $ok ? mysqli_insert_id($this->db) : false;
        mysqli_stmt_close($stmt);
        return $id;
    }

    // Update a drink
    public function update_product($id, $p, $image)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = 'UPDATE buzz_products
                SET product_cat = ?, product_title = ?, product_price = ?,
                    product_desc = ?, product_image = ?, product_keywords = ?,
                    is_alcoholic = ?, alcohol_level = ?, volume_ml = ?
                WHERE product_id = ?';
        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'isssssisii',
            $p['cat'], $p['title'], $p['price'], $p['desc'],
            $image, $p['keywords'], $p['alcoholic'], $p['level'], $p['volume'], $id);

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Show or hide a drink
    public function set_product_active($id, $active)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'UPDATE buzz_products SET is_active = ? WHERE product_id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ii', $active, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Get one drink
    public function get_product($id)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = 'SELECT product_id, product_cat, product_title, product_price,
                       product_desc, product_image, product_keywords, is_alcoholic, alcohol_level, volume_ml, is_active
                FROM buzz_products WHERE product_id = ? LIMIT 1';
        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : false;
        mysqli_stmt_close($stmt);

        return $row ? $row : false;
    }

    // Build the filter part of the shop query
    private function shop_where($f)
    {
        $where  = ['p.is_active = 1'];
        $types  = '';
        $params = [];

        if ($f['q'] !== '') {
            // Search for % and _ as normal characters
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $where[] = '(p.product_title LIKE ? OR p.product_keywords LIKE ?)';
            $types  .= 'ss';
            $params[] = $like;
            $params[] = $like;
        }
        if ($f['cat']) {
            $where[] = 'p.product_cat = ?';
            $types  .= 'i';
            $params[] = $f['cat'];
        }
        if ($f['level'] !== '') {
            $where[] = 'p.alcohol_level = ?';
            $types  .= 's';
            $params[] = $f['level'];
        }

        return ['WHERE ' . implode(' AND ', $where), $types, $params];
    }

    // One page of shop drinks
    public function get_shop_products($f, $limit, $offset)
    {
        [$where, $types, $params] = $this->shop_where($f);

        $sql = "SELECT p.product_id, p.product_title, p.product_price, p.product_image,
                       p.is_alcoholic, p.alcohol_level, p.volume_ml, c.cat_name
                FROM buzz_products p
                JOIN buzz_categories c ON c.cat_id = p.product_cat
                $where
                ORDER BY p.product_id DESC
                LIMIT ? OFFSET ?";
        $types   .= 'ii';
        $params[] = $limit;
        $params[] = $offset;

        $rows = $this->db_prepared_fetch_all($sql, $types, $params);
        return $rows ? $rows : [];
    }

    // Number of shop drinks (for pagination)
    public function count_shop_products($f)
    {
        [$where, $types, $params] = $this->shop_where($f);
        $rows = $this->db_prepared_fetch_all("SELECT COUNT(*) AS n FROM buzz_products p $where", $types, $params);
        return $rows ? (int) $rows[0]['n'] : 0;
    }

    // One drink for the drink page
    public function get_shop_product($id)
    {
        $sql = 'SELECT p.product_id, p.product_title, p.product_price, p.product_desc, p.product_image,
                       p.product_keywords, p.is_alcoholic, p.alcohol_level, p.volume_ml,
                       c.cat_id, c.cat_name
                FROM buzz_products p
                JOIN buzz_categories c ON c.cat_id = p.product_cat
                WHERE p.product_id = ? AND p.is_active = 1
                LIMIT 1';
        $rows = $this->db_prepared_fetch_all($sql, 'i', [$id]);
        return $rows ? $rows[0] : false;
    }

    // All drinks, for the admin page
    public function get_all_products_admin()
    {
        $sql = 'SELECT p.product_id, p.product_title, p.product_price, p.product_image,
                       p.is_alcoholic, p.alcohol_level, p.volume_ml, p.is_active, c.cat_name
                FROM buzz_products p
                JOIN buzz_categories c ON c.cat_id = p.product_cat
                ORDER BY p.product_id DESC';
        $rows = $this->db_fetch_all($sql);
        return $rows ? $rows : [];
    }
}
