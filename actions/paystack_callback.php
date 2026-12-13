<?php
// actions/paystack_callback.php
// Checks the payment with Paystack and marks the order as paid.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/order_controller.php (payments group)
// Independently developed: same as controllers/order_controller.php (payments group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/order_controller.php';
require_once __DIR__ . '/../controllers/cart_controller.php';

function fail_payment($message)
{
    $_SESSION['cart_error'] = $message;
    header('Location: ' . BASE_URL . 'views/cart.php');
    exit;
}

$reference = $_GET['reference'] ?? ($_GET['trxref'] ?? '');

if (!is_order_reference($reference)) {
    fail_payment('We could not find that payment.');
}

$order = get_order_by_ref_ctr($reference);
if (!$order) {
    fail_payment('We could not find that order.');
}

// Invoice page link
$invoice_page = invoice_url($order);

// Already paid
if ($order['order_status'] === 'paid') {
    header('Location: ' . $invoice_page);
    exit;
}

// Check the payment with Paystack
$tx = paystack_verify($reference);
if ($tx === null) {
    fail_payment('We could not confirm your payment with Paystack just now. If you were charged, '
        . 'please contact us and quote order ' . $reference . '.');
}

if (($tx['status'] ?? '') !== 'success') {
    fail_payment('Your payment was not completed, so you have not been charged. Your cart is unchanged; you can try again.');
}

// Make sure the payment matches the order
$charged = paystack_charge_amount($order['order_total']);
$right_payment = ($tx['reference'] ?? '') === $reference
    && strtoupper($tx['currency'] ?? '') === PAYSTACK_CURRENCY
    && (int) ($tx['amount'] ?? 0) === ghs_to_pesewas($charged);

if (!$right_payment) {
    error_log('Paystack amount/currency mismatch for ' . $reference . ': ' . json_encode($tx));
    fail_payment('The payment did not match your order. Please contact us and quote order ' . $reference . '.');
}

// Save the payment
if (!record_payment_ctr($order, $charged, PAYSTACK_CURRENCY, $reference)) {
    error_log('Could not record verified payment for ' . $reference);
    fail_payment('Your payment went through, but we could not update your order. '
        . 'Please contact us and quote order ' . $reference . '.');
}

// Empty a guest's cart
if ($order['customer_id'] === null && !is_logged_in()) {
    cart_clear_guest();
}

$_SESSION['invoice_success'] = 'Payment received. Thank you for your order!';
header('Location: ' . $invoice_page);
exit;
