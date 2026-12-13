<?php
// classes/customer_class.php
// Database functions for customers.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/db_class.php';

class customer_class extends db_connection
{
    // Add a new customer
    public function add_customer($name, $email, $password_hash, $contact, $dob, $role)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = "INSERT INTO buzz_customer
                    (customer_name, customer_email, customer_pass, customer_contact, customer_dob, user_role)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssssss', $name, $email, $password_hash, $contact, $dob, $role);

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Check if an email is already registered
    public function email_exists($email)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db, 'SELECT customer_id FROM buzz_customer WHERE customer_email = ? LIMIT 1');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    // Get a customer by email
    public function get_customer_by_email($email)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $sql = 'SELECT customer_id, customer_name, customer_email, customer_pass, customer_contact,
                       user_role
                FROM buzz_customer WHERE customer_email = ? LIMIT 1';
        $stmt = mysqli_prepare($this->db, $sql);
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : false;
        mysqli_stmt_close($stmt);

        return $row ? $row : false;
    }

    // Get a customer's date of birth
    public function get_customer_dob($id)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT customer_dob FROM buzz_customer WHERE customer_id = ? LIMIT 1', 'i', [$id]);
        return $rows ? $rows[0]['customer_dob'] : null;
    }

    // ---------- Password reset ----------

    // Save a new reset token
    public function set_reset_token($id, $token_hash, $expires)
    {
        if (!$this->db_connect()) {
            return false;
        }
        $stmt = mysqli_prepare($this->db,
            'UPDATE buzz_customer SET reset_token_hash = ?, reset_expires = ? WHERE customer_id = ?');
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'ssi', $token_hash, $expires, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Find the customer for a reset link
    public function get_customer_by_reset_hash($token_hash)
    {
        $rows = $this->db_prepared_fetch_all(
            'SELECT customer_id, customer_name, customer_email, reset_expires
             FROM buzz_customer WHERE reset_token_hash = ? LIMIT 1', 's', [$token_hash]);
        return $rows ? $rows[0] : false;
    }

    // Save the new password
    public function reset_password($id, $token_hash, $password_hash)
    {
        if (!$this->db_connect()) {
            return false;
        }
        $stmt = mysqli_prepare($this->db,
            'UPDATE buzz_customer
             SET customer_pass = ?, reset_token_hash = NULL, reset_expires = NULL
             WHERE customer_id = ? AND reset_token_hash = ?');
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'sis', $password_hash, $id, $token_hash);
        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
        mysqli_stmt_close($stmt);
        return $ok;
    }
}
