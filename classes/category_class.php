<?php
// classes/category_class.php
// Database functions for categories.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as classes/db_class.php (database classes)
// Independently developed: same as classes/db_class.php (database classes)

require_once __DIR__ . '/db_class.php';

class category_class extends db_connection
{
    // Add a category
    public function add_category($name)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'INSERT INTO buzz_categories (cat_name) VALUES (?)');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 's', $name);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Rename a category
    public function update_category($id, $name)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'UPDATE buzz_categories SET cat_name = ? WHERE cat_id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'si', $name, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Check if a category name is already used
    public function category_exists($name, $exclude_id = 0)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db,
            'SELECT cat_id FROM buzz_categories WHERE cat_name = ? AND cat_id <> ? LIMIT 1');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'si', $name, $exclude_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    // Get one category
    public function get_category($id)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'SELECT cat_id, cat_name FROM buzz_categories WHERE cat_id = ? LIMIT 1');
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

    // Get all categories
    public function get_all_categories()
    {
        $rows = $this->db_fetch_all('SELECT cat_id, cat_name FROM buzz_categories ORDER BY cat_name ASC');
        return $rows ? $rows : [];
    }
}
