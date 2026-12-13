<?php
// actions/forgot_password_action.php
// Sends a password reset link.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/customer_controller.php';

$form_page = BASE_URL . 'views/forgot_password.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $form_page);
    exit;
}

$email = trim($_POST['email'] ?? '');
$_SESSION['forgot_old_email'] = $email;

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $_SESSION['forgot_error'] = 'Please enter a valid email address.';
    header('Location: ' . $form_page);
    exit;
}

// Limit to one email a minute
$last = $_SESSION['last_reset_request'] ?? 0;
if (time() - $last < 60) {
    $_SESSION['forgot_error'] = 'We just sent a link. Please wait a minute before asking for another one.';
    header('Location: ' . $form_page);
    exit;
}
$_SESSION['last_reset_request'] = time();

request_password_reset_ctr($email);

// Show the same message either way
$_SESSION['forgot_success'] = 'If ' . $email . ' has a Buzz & Bloom account, a link to reset the password '
    . 'is on its way. It works for ' . RESET_LINK_MINUTES . ' minutes. Check your inbox (and spam folder).';
header('Location: ' . $form_page);
exit;
