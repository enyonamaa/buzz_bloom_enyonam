<?php
// classes/experience_class.php
// Database functions for experience requests.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as classes/db_class.php (database classes)
// Independently developed: same as classes/db_class.php (database classes)

require_once __DIR__ . '/db_class.php';

class experience_class extends db_connection
{
    // Columns used by the lists
    private const SELECT = 'SELECT r.request_id, r.customer_id, r.event_type, r.event_date, r.event_location,
                                   r.guest_count, r.drink_preferences, r.budget, r.notes, r.status,
                                   r.quoted_price, r.admin_note, r.created_at,
                                   c.customer_name, c.customer_email, c.customer_contact
                            FROM buzz_experience_requests r
                            JOIN buzz_customer c ON c.customer_id = r.customer_id';

    // Save a new request
    public function add_request($customer_id, $r)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db,
            'INSERT INTO buzz_experience_requests
                 (customer_id, event_type, event_date, event_location, guest_count, drink_preferences, budget, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        if (!$stmt) {
            return false;
        }

        // Budget is optional
        mysqli_stmt_bind_param($stmt, 'isssisss',
            $customer_id, $r['event_type'], $r['event_date'], $r['event_location'],
            $r['guest_count'], $r['drink_preferences'], $r['budget'], $r['notes']);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // A customer's requests
    public function get_customer_requests($customer_id)
    {
        $rows = $this->db_prepared_fetch_all(
            self::SELECT . ' WHERE r.customer_id = ? ORDER BY r.created_at DESC, r.request_id DESC',
            'i', [$customer_id]);
        return $rows ? $rows : [];
    }

    // All requests, optionally filtered by status
    public function get_all_requests($status = '')
    {
        $order = " ORDER BY FIELD(r.status, 'pending', 'quoted', 'confirmed', 'declined'), r.event_date ASC, r.request_id ASC";

        $rows = $status === ''
            ? $this->db_prepared_fetch_all(self::SELECT . $order)
            : $this->db_prepared_fetch_all(self::SELECT . ' WHERE r.status = ?' . $order, 's', [$status]);
        return $rows ? $rows : [];
    }

    // Number of requests per status
    public function count_by_status()
    {
        $rows = $this->db_fetch_all('SELECT status, COUNT(*) AS n FROM buzz_experience_requests GROUP BY status');
        $counts = [];
        foreach ($rows ? $rows : [] as $row) {
            $counts[$row['status']] = (int) $row['n'];
        }
        return $counts;
    }

    // Get one request
    public function get_request($id)
    {
        $rows = $this->db_prepared_fetch_all(self::SELECT . ' WHERE r.request_id = ? LIMIT 1', 'i', [$id]);
        return $rows ? $rows[0] : false;
    }

    // Update a request's status, quote and note
    public function update_request($id, $status, $quoted_price, $admin_note)
    {
        if (!$this->db_connect()) {
            return false;
        }

        $stmt = mysqli_prepare($this->db,
            'UPDATE buzz_experience_requests SET status = ?, quoted_price = ?, admin_note = ? WHERE request_id = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'sssi', $status, $quoted_price, $admin_note, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }
}
