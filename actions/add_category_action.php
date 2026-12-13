<?php
// actions/add_category_action.php
// Saves a new category (admin only).
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: server-side checks of the form input, messages passed back to the form through the session, redirects
// Independently developed: what each form does and saves, the validation rules (required fields, lengths), where the visitor goes after each action

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/category_controller.php';

require_admin();

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/category.php');
    exit;
}

$name = trim($_POST['cat_name'] ?? '');

// Validate
if (strlen($name) < 2 || strlen($name) > 100) {
    $_SESSION['cat_error'] = 'Please enter a category name (2 to 100 characters).';
    $_SESSION['cat_old'] = $name;
    header('Location: ' . BASE_URL . 'admin/category.php');
    exit;
}

// No duplicates
if (category_exists_ctr($name)) {
    $_SESSION['cat_error'] = 'A category called "' . $name . '" already exists.';
    $_SESSION['cat_old'] = $name;
    header('Location: ' . BASE_URL . 'admin/category.php');
    exit;
}

// Save
if (add_category_ctr($name)) {
    $_SESSION['cat_success'] = 'Category "' . $name . '" was added.';
} else {
    $_SESSION['cat_error'] = 'Something went wrong while saving the category. Please try again.';
    $_SESSION['cat_old'] = $name;
}

header('Location: ' . BASE_URL . 'admin/category.php');
exit;
