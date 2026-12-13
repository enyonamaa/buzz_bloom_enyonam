<?php
// actions/login_action.php
// Logs the user in.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/customer_controller.php';
require_once __DIR__ . '/../controllers/cart_controller.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic checks
if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Please enter your email and password.';
    $_SESSION['login_old_email'] = $email;
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $_SESSION['login_error'] = 'Please enter a valid email address.';
    $_SESSION['login_old_email'] = $email;
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

$customer = login_customer_ctr($email, $password);

// Wrong email or password
if (!$customer) {
    $_SESSION['login_error'] = 'Incorrect email or password.';
    $_SESSION['login_old_email'] = $email;
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// Log the user in
session_regenerate_id(true);
$_SESSION['customer_id']    = $customer['customer_id'];
$_SESSION['customer_name']  = $customer['customer_name'];
$_SESSION['customer_email'] = $customer['customer_email'];
$_SESSION['user_role']      = $customer['user_role'];

// Move the guest cart into the account
cart_merge_guest_into($customer['customer_id']);

// Go back to the page they came from, if any
$after_login = $_SESSION['after_login'] ?? '';
unset($_SESSION['after_login']);

if (is_safe_return_path($after_login)) {
    header('Location: ' . BASE_URL . $after_login);
} elseif ($customer['user_role'] === 'admin') {
    // Admins go to the dashboard, customers to the shop
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
} else {
    header('Location: ' . BASE_URL . 'views/shop.php');
}
exit;
