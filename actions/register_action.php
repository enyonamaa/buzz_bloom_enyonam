<?php
// actions/register_action.php
// Registers a new customer.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/customer_controller.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'views/register.php');
    exit;
}

// Read the form values
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$contact  = trim($_POST['contact'] ?? '');
$dob      = trim($_POST['dob'] ?? '');

$errors = [];

// Validate
if (strlen($name) < 2 || strlen($name) > 100) {
    $errors[] = 'Please enter your full name (2 to 100 characters).';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors[] = 'Please enter a valid email address.';
} elseif (email_domain_accepts_mail($email) === false) {
    // The email domain cannot receive mail
    $errors[] = 'We could not find the email provider "' . substr(strrchr($email, '@'), 1) . '". Please check your email address for typos.';
}

// Check the password
$errors = array_merge($errors, password_errors($password, $confirm));

if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $contact)) {
    $errors[] = 'Please enter a valid phone number (7 to 15 digits).';
}

// Date of birth must be a valid date
if ($dob === '') {
    $errors[] = 'Please enter your date of birth.';
} else {
    $date = DateTime::createFromFormat('!Y-m-d', $dob);
    $valid = $date && $date->format('Y-m-d') === $dob
        && $date <= new DateTime('today') && $date >= new DateTime('1900-01-01');
    if (!$valid) {
        $errors[] = 'Please enter a valid date of birth.';
    }
}

// New accounts are always customers
$role = 'customer';

// Email must not already be registered
if (!$errors && email_exists_ctr($email)) {
    $errors[] = 'That email is already registered. Try logging in instead.';
}

// Go back to the form with the errors
if ($errors) {
    $_SESSION['reg_errors'] = $errors;
    $_SESSION['reg_old'] = [
        'name' => $name, 'email' => $email, 'contact' => $contact, 'dob' => $dob,
    ];
    header('Location: ' . BASE_URL . 'views/register.php');
    exit;
}

// Save the customer with a hashed password
$hash = password_hash($password, PASSWORD_DEFAULT);
if (!register_customer_ctr($name, $email, $hash, $contact, $dob, $role)) {
    $_SESSION['reg_errors'] = ['Something went wrong while creating your account. Please try again.'];
    $_SESSION['reg_old'] = [
        'name' => $name, 'email' => $email, 'contact' => $contact, 'dob' => $dob,
    ];
    header('Location: ' . BASE_URL . 'views/register.php');
    exit;
}

// Account created: go to the login page
$_SESSION['login_old_email'] = $email;
$_SESSION['flash_success'] = 'Your account has been created. You can log in now.';
header('Location: ' . BASE_URL . 'views/login.php');
exit;
