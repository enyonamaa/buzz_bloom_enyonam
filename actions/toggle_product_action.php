<?php
// actions/toggle_product_action.php
// Hides or shows a drink (admin only).
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/product_controller.php';

require_admin();

$list = BASE_URL . 'admin/product.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $list);
    exit;
}

$id     = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$active = $_POST['active'] ?? '';
$product = $id ? get_product_ctr($id) : false;

if (!$product || ($active !== '0' && $active !== '1')) {
    $_SESSION['prod_errors'] = ['That drink could not be found.'];
    header('Location: ' . $list);
    exit;
}

if (set_product_active_ctr($id, (int) $active)) {
    $_SESSION['prod_success'] = $active === '1'
        ? 'Drink "' . drink_full_name($product) . '" is now shown in the shop.'
        : 'Drink "' . drink_full_name($product) . '" is now hidden from the shop.';
} else {
    $_SESSION['prod_errors'] = ['Something went wrong. Please try again.'];
}

header('Location: ' . $list);
exit;
