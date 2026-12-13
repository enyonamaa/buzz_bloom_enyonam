<?php
// actions/experience_request_action.php
// Saves a customer's experience request.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/experience_controller.php';

$form = BASE_URL . 'views/experience_request.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $form);
    exit;
}

// Customers must be logged in
if (!is_logged_in()) {
    $_SESSION['after_login'] = 'views/experience_request.php';
    $_SESSION['flash_success'] = 'Please log in to request a curated experience.';
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// Admins cannot make requests
if (is_admin()) {
    header('Location: ' . BASE_URL . 'admin/requests.php');
    exit;
}

[$request, $errors] = validate_request_input($_POST);

if ($errors) {
    $_SESSION['request_errors'] = $errors;
    // Keep what was typed
    $old = [];
    foreach (['event_type', 'event_date', 'event_location', 'guest_count', 'drink_preferences', 'budget', 'notes'] as $key) {
        $old[$key] = trim($_POST[$key] ?? '');
    }
    $_SESSION['request_old'] = $old;
    header('Location: ' . $form);
    exit;
}

if (add_request_ctr($_SESSION['customer_id'], $request)) {
    $_SESSION['request_success'] = 'Thank you! Your request for your ' . $request['event_type'] . ' on '
        . request_date($request['event_date']) . ' has been sent. We will reply with a quote here.';
    header('Location: ' . BASE_URL . 'views/my_requests.php');
} else {
    $_SESSION['request_errors'] = ['Something went wrong while sending your request. Please try again.'];
    $_SESSION['request_old'] = $request;
    header('Location: ' . $form);
}
exit;
