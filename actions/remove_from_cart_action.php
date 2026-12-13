<?php
// actions/remove_from_cart_action.php
// Removes a drink from the cart.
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

// The drink must be in this visitor's cart
if (!$product_id || !cart_has($product_id)) {
    $_SESSION['cart_error'] = 'That drink is not in your cart.';
    header('Location: ' . $cart_page);
    exit;
}

// Ask for confirmation first
if (($_POST['confirm'] ?? '') !== 'yes') {
    header('Location: ' . $cart_page . '?remove=' . $product_id . '#item-' . $product_id);
    exit;
}

if (cart_remove($product_id)) {
    $_SESSION['cart_success'] = 'Drink removed from your cart.';
} else {
    $_SESSION['cart_error'] = 'Something went wrong while updating your cart. Please try again.';
}

header('Location: ' . $cart_page);
exit;
