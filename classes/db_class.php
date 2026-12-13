<?php
// classes/db_class.php
// Database connection used by all the classes.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: prepared statements (protection against SQL injection), shared fetch helper
// Independently developed: the queries each page needs (add, edit, list, filter), the tables and columns used

require_once __DIR__ . '/../settings/db_cred.php';

class db_connection
{
    public $db = null;

    // Connect to the database
    public function db_connect()
    {
        if ($this->db) {
            return true;
        }

        // Return false on errors instead of stopping the page
        mysqli_report(MYSQLI_REPORT_OFF);

        // Give up after 5 seconds instead of leaving the page loading
        $conn = mysqli_init();
        mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
        if (!@mysqli_real_connect($conn, DB_HOST, DB_USER, DB_PASS, DB_NAME)) {
            error_log('Database connection failed: ' . mysqli_connect_error());
            return false;
        }

        mysqli_set_charset($conn, 'utf8mb4');
        $this->db = $conn;
        return true;
    }

    // Run a query
    public function db_query($sql)
    {
        if (!$this->db_connect()) {
            return false;
        }
        return mysqli_query($this->db, $sql);
    }

    // Run a query and return all rows
    public function db_fetch_all($sql)
    {
        $result = $this->db_query($sql);
        if (!$result) {
            return false;
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Run a prepared query and return all rows
    public function db_prepared_fetch_all($sql, $types = '', $params = [])
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : false;
        mysqli_stmt_close($stmt);
        return $rows;
    }
}
