<?php
// actions/reset_password_action.php
// Saves a new password from a reset link.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/customer_controller.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'views/forgot_password.php');
    exit;
}

$token    = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// Page to go back to
$form_page = BASE_URL . 'views/reset_password.php?token='
    . (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token) ? $token : '');

// The reset link must still be valid
[$status] = check_reset_token_ctr($token);
if ($status !== 'ok') {
    header('Location: ' . $form_page);
    exit;
}

$errors = password_errors($password, $confirm);
if ($errors) {
    $_SESSION['reset_errors'] = $errors;
    header('Location: ' . $form_page);
    exit;
}

if (!reset_password_ctr($token, $password)) {
    $_SESSION['reset_errors'] = ['Something went wrong while saving your new password. Please try again.'];
    header('Location: ' . $form_page);
    exit;
}

$_SESSION['flash_success'] = 'Your password has been changed. You can log in with it now.';
header('Location: ' . BASE_URL . 'views/login.php');
exit;
