<?php
// actions/add_to_cart_action.php
// Adds a drink to the cart.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';
require_once __DIR__ . '/../controllers/product_controller.php';
require_once __DIR__ . '/../controllers/customer_controller.php';

// Page to go back to afterwards
$return = $_POST['return'] ?? '';
if (!is_safe_return_path($return)) {
    $return = 'views/shop.php';
}
$back = BASE_URL . $return;

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'views/shop.php');
    exit;
}

$product_id = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$qty = filter_var($_POST['qty'] ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);

// The drink must exist and be on sale
$product = $product_id ? get_shop_product_ctr($product_id) : false;
if (!$product) {
    $_SESSION['cart_error'] = 'That drink is no longer available.';
    header('Location: ' . $back);
    exit;
}

// Go back to this drink's card
$_SESSION['cart_for'] = (int) $product['product_id'];
$back .= '#drink-' . (int) $product['product_id'];

if ($qty === false) {
    $_SESSION['cart_error'] = 'Please choose a quantity between 1 and 99.';
    header('Location: ' . $back);
    exit;
}

// Under-18 customers cannot add alcoholic drinks
if ($product['is_alcoholic'] && is_logged_in() && customer_is_under_18_ctr($_SESSION['customer_id'])) {
    $_SESSION['cart_error'] = '"' . drink_full_name($product) . '" contains alcohol, so it can only be bought by customers aged 18 or over. Try a Chill Zone drink instead: they have no alcohol.';
    header('Location: ' . $back);
    exit;
}

if (cart_add($product_id, $qty)) {
    $_SESSION['cart_success'] = $qty > 1
        ? 'Added ' . $qty . ' × "' . drink_full_name($product) . '" to your cart.'
        : 'Added "' . drink_full_name($product) . '" to your cart.';
} else {
    $_SESSION['cart_error'] = 'Something went wrong while adding the drink to your cart. Please try again.';
}

header('Location: ' . $back);
exit;
