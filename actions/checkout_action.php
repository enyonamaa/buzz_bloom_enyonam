<?php
// actions/checkout_action.php
// Creates the order and sends the customer to Paystack to pay.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/order_controller.php (payments group)
// Independently developed: same as controllers/order_controller.php (payments group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';
require_once __DIR__ . '/../controllers/order_controller.php';
require_once __DIR__ . '/../controllers/customer_controller.php';
require_once __DIR__ . '/../controllers/delivery_controller.php';

$checkout_page = BASE_URL . 'views/checkout.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $checkout_page);
    exit;
}

function back_to_checkout($errors, $old = [])
{
    $_SESSION['checkout_errors'] = $errors;
    $_SESSION['checkout_old'] = $old;
    header('Location: ' . BASE_URL . 'views/checkout.php');
    exit;
}

if (!paystack_is_configured()) {
    back_to_checkout(['Online payment is not set up yet. Please try again later.']);
}

// Only drinks that are still on sale are ordered
$items = cart_items_on_sale(cart_items());

if (!$items) {
    $_SESSION['cart_error'] = 'Your cart has no drinks to check out.';
    header('Location: ' . BASE_URL . 'views/cart.php');
    exit;
}

$has_alcohol = cart_has_alcohol($items);

// Delivery details are required
$delivery = current_delivery();
if (!$delivery) {
    $_SESSION['delivery_errors'] = ['Please add your delivery details before paying.'];
    header('Location: ' . BASE_URL . 'views/checkout.php?change_delivery=1#delivery');
    exit;
}

if (is_logged_in()) {
    $customer_id = $_SESSION['customer_id'];
    $guest = null;
    $email = $_SESSION['customer_email'];

    if ($has_alcohol && customer_is_under_18_ctr($customer_id)) {
        back_to_checkout(['Your cart has alcoholic drinks, which can only be bought by customers aged 18 or over. Please remove them from your cart.']);
    }
} else {
    $customer_id = null;
    $name  = trim($_POST['guest_name'] ?? '');
    $email = trim($_POST['guest_email'] ?? '');
    $age   = ($_POST['age_confirm'] ?? '') === 'yes';
    $old   = ['guest_name' => $name, 'guest_email' => $email, 'age_confirm' => $age ? 'yes' : ''];

    $errors = [];
    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Please enter your name (2 to 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($has_alcohol && !$age) {
        $errors[] = 'Your cart has alcoholic drinks. Please confirm you are 18 or over.';
    }
    if ($errors) {
        back_to_checkout($errors, $old);
    }

    $guest = ['name' => $name, 'email' => $email, 'key' => new_guest_key()];
}

// Order total: drinks plus delivery
$total = number_format(cart_total($items) + $delivery['fee'], 2, '.', '');
$reference = new_order_reference();

// Save the order first
if (!create_order_ctr($customer_id, $guest, $reference, $total, $items, $delivery)) {
    back_to_checkout(['Something went wrong while creating your order. Please try again.'], $old ?? []);
}

// Start the payment on Paystack
$pay_url = paystack_initialize($email, paystack_charge_amount($total), $reference, BASE_URL . 'actions/paystack_callback.php');

if (!$pay_url) {
    back_to_checkout(['We could not connect to Paystack. You have not been charged. Please try again.'], $old ?? []);
}

header('Location: ' . $pay_url);
exit;
