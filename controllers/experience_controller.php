<?php
// controllers/experience_controller.php
// Experience request functions used by the pages.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as controllers/category_controller.php (controllers)
// Independently developed: same as controllers/category_controller.php (controllers)

require_once __DIR__ . '/../classes/experience_class.php';

// Request statuses
const REQUEST_STATUSES = [
    'pending'   => ['Pending',   'We have your request and will send you a quote soon.'],
    'quoted'    => ['Quoted',    'We have sent you a quote. We will be in touch to confirm the details.'],
    'confirmed' => ['Confirmed', 'Your drink experience is booked. See you there!'],
    'declined'  => ['Declined',  'Sorry, we cannot take on this event.'],
];

// How far ahead an event can be booked
const REQUEST_MAX_YEARS_AHEAD = 2;
const REQUEST_MAX_GUESTS = 5000;

function add_request_ctr($customer_id, $r)
{
    $experience = new experience_class();
    return $experience->add_request($customer_id, $r);
}

function get_customer_requests_ctr($customer_id)
{
    $experience = new experience_class();
    return $experience->get_customer_requests($customer_id);
}

function get_all_requests_ctr($status = '')
{
    $experience = new experience_class();
    return $experience->get_all_requests($status);
}

function count_requests_by_status_ctr()
{
    $experience = new experience_class();
    return $experience->count_by_status();
}

function get_request_ctr($id)
{
    $experience = new experience_class();
    return $experience->get_request($id);
}

function update_request_ctr($id, $status, $quoted_price, $admin_note)
{
    $experience = new experience_class();
    return $experience->update_request($id, $status, $quoted_price, $admin_note);
}

// Label for a status
function request_status_label($status)
{
    return REQUEST_STATUSES[$status][0] ?? ucfirst($status);
}

// Format a date
function request_date($ymd)
{
    $date = DateTime::createFromFormat('!Y-m-d', substr((string) $ymd, 0, 10));
    return $date ? $date->format('j F Y') : $ymd;
}

// Check an optional amount of money
function parse_optional_ghs($text)
{
    if ($text === '') {
        return [null, true];
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $text) || (float) $text <= 0) {
        return [null, false];
    }
    return [number_format((float) $text, 2, '.', ''), true];
}

// Check the request form
function validate_request_input($post)
{
    $errors = [];

    $event_type  = trim($post['event_type'] ?? '');
    $event_date  = trim($post['event_date'] ?? '');
    $location    = trim($post['event_location'] ?? '');
    $guests      = trim($post['guest_count'] ?? '');
    $preferences = trim($post['drink_preferences'] ?? '');
    $budget      = trim($post['budget'] ?? '');
    $notes       = trim($post['notes'] ?? '');

    if (strlen($event_type) < 2 || strlen($event_type) > 100) {
        $errors[] = 'Please say what kind of event it is (2 to 100 characters), for example a wedding or a birthday.';
    }

    // The event date must be after today
    $date = DateTime::createFromFormat('!Y-m-d', $event_date);
    $today = new DateTime('today');
    $latest = (new DateTime('today'))->modify('+' . REQUEST_MAX_YEARS_AHEAD . ' years');
    if (!$date || $date->format('Y-m-d') !== $event_date) {
        $errors[] = 'Please enter the date of the event.';
    } elseif ($date <= $today) {
        $errors[] = 'The event date must be in the future.';
    } elseif ($date > $latest) {
        $errors[] = 'We can only take requests for events up to ' . REQUEST_MAX_YEARS_AHEAD . ' years ahead.';
    }

    if (strlen($location) < 2 || strlen($location) > 200) {
        $errors[] = 'Please enter where the event is (2 to 200 characters).';
    }

    $guest_count = filter_var($guests, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => REQUEST_MAX_GUESTS]]);
    if ($guest_count === false) {
        $errors[] = 'The number of guests must be a whole number from 1 to ' . REQUEST_MAX_GUESTS . '.';
    }

    if (strlen($preferences) > 500) {
        $errors[] = 'Drink preferences can be at most 500 characters.';
    }

    [$budget_value, $budget_ok] = parse_optional_ghs($budget);
    if (!$budget_ok) {
        $errors[] = 'The budget must be an amount in GHS greater than 0, for example 1500 or 1500.50, or left empty.';
    }

    if (strlen($notes) > 500) {
        $errors[] = 'Notes can be at most 500 characters.';
    }

    $clean = [
        'event_type'        => $event_type,
        'event_date'        => $event_date,
        'event_location'    => $location,
        'guest_count'       => $guest_count === false ? 0 : $guest_count,
        'drink_preferences' => $preferences === '' ? null : $preferences,
        'budget'            => $budget_value,
        'notes'             => $notes === '' ? null : $notes,
    ];

    return [$clean, $errors];
}

// Check the admin's update form
function validate_request_update($post)
{
    $errors = [];

    $status = $post['status'] ?? '';
    $price  = trim($post['quoted_price'] ?? '');
    $note   = trim($post['admin_note'] ?? '');

    if (!array_key_exists($status, REQUEST_STATUSES)) {
        $errors[] = 'Please choose a status.';
    }

    [$price_value, $price_ok] = parse_optional_ghs($price);
    if (!$price_ok) {
        $errors[] = 'The quoted price must be an amount in GHS greater than 0, for example 2500 or 2500.50.';
    } elseif ($price_value === null && ($status === 'quoted' || $status === 'confirmed')) {
        // A price is needed once a request is quoted
        $errors[] = 'Please enter the quoted price for a request that is ' . strtolower(request_status_label($status)) . '.';
    }

    if (strlen($note) > 500) {
        $errors[] = 'The note can be at most 500 characters.';
    }

    $clean = [
        'status'       => $status,
        'quoted_price' => $price_value,
        'admin_note'   => $note === '' ? null : $note,
    ];

    return [$clean, $errors];
}
