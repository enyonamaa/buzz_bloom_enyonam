<?php
// actions/delivery_action.php
// Saves the delivery details from the checkout page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/delivery_controller.php';

$checkout_page = BASE_URL . 'views/checkout.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $checkout_page);
    exit;
}

[$errors, $details] = validate_delivery($_POST['area'] ?? '', $_POST['address'] ?? '', $_POST['phone'] ?? '');

if ($errors) {
    $_SESSION['delivery_errors'] = $errors;
    $_SESSION['delivery_old'] = $details;
    header('Location: ' . $checkout_page . '?change_delivery=1#delivery');
    exit;
}

save_delivery($details);
header('Location: ' . $checkout_page . '#delivery');
exit;
