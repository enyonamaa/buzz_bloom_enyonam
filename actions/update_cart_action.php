<?php
// actions/update_cart_action.php
// Changes the quantity of a drink in the cart.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';

$cart_page = BASE_URL . 'views/cart.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $cart_page);
    exit;
}

$product_id = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$qty        = filter_var($_POST['qty'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);

// The drink must be in this visitor's cart
if (!$product_id || !cart_has($product_id)) {
    $_SESSION['cart_error'] = 'That drink is not in your cart.';
    header('Location: ' . $cart_page);
    exit;
}

if ($qty === false) {
    $_SESSION['cart_error'] = 'Please enter a quantity between 1 and 99. To take a drink out, use Remove.';
    header('Location: ' . $cart_page);
    exit;
}

if (cart_set_qty($product_id, $qty)) {
    $_SESSION['cart_success'] = 'Quantity updated.';
} else {
    $_SESSION['cart_error'] = 'Something went wrong while updating your cart. Please try again.';
}

header('Location: ' . $cart_page);
exit;
