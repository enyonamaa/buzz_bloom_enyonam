<?php
// actions/update_category_action.php
// Renames a category (admin only).
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/category_controller.php';

require_admin();

$list = BASE_URL . 'admin/category.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $list);
    exit;
}

$id   = filter_var($_POST['cat_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$name = trim($_POST['cat_name'] ?? '');

// The category must exist
if (!$id || !get_category_ctr($id)) {
    $_SESSION['cat_error'] = 'That category could not be found.';
    header('Location: ' . $list);
    exit;
}

$back = $list . '?edit=' . $id;

// Validate
if (strlen($name) < 2 || strlen($name) > 100) {
    $_SESSION['cat_error'] = 'Please enter a category name (2 to 100 characters).';
    $_SESSION['cat_old'] = $name;
    header('Location: ' . $back);
    exit;
}

// No duplicates
if (category_exists_ctr($name, $id)) {
    $_SESSION['cat_error'] = 'A category called "' . $name . '" already exists.';
    $_SESSION['cat_old'] = $name;
    header('Location: ' . $back);
    exit;
}

// Save
if (update_category_ctr($id, $name)) {
    $_SESSION['cat_success'] = 'Category renamed to "' . $name . '".';
    header('Location: ' . $list);
} else {
    $_SESSION['cat_error'] = 'Something went wrong while saving the category. Please try again.';
    $_SESSION['cat_old'] = $name;
    header('Location: ' . $back);
}
exit;
