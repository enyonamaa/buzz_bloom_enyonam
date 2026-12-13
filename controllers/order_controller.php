<?php
// controllers/order_controller.php
// Order and payment functions used by the pages.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: Paystack API calls (starting and verifying a payment), server-side payment checks (reference, currency and amount), recording the payment and emptying the cart in one database transaction, GHS 1 demo mode
// Independently developed: checkout flow and the order of its steps, choice of Paystack and GHS, order and invoice details stored, delivery fee added to the total

require_once __DIR__ . '/../classes/order_class.php';
require_once __DIR__ . '/product_controller.php';
require_once __DIR__ . '/../settings/paystack_cred.php';

// Create an order
function create_order_ctr($customer_id, $guest, $invoice_no, $total, $items, $delivery)
{
    $order = new order_class();
    return $order->create_order($customer_id, $guest, $invoice_no, $total, $items, $delivery);
}

// All orders for the admin page
function get_all_orders_ctr($status)
{
    $order = new order_class();
    return $order->get_all_orders($status);
}

// New secret key for a guest's invoice link
function new_guest_key()
{
    return bin2hex(random_bytes(16));
}

// Invoice page link
function invoice_url($order)
{
    $url = BASE_URL . 'views/invoice.php?ref=' . rawurlencode($order['invoice_no']);
    if ($order['customer_id'] === null && $order['guest_key']) {
        $url .= '&key=' . $order['guest_key'];
    }
    return $url;
}

// Who can see an invoice
function can_view_order($order, $key)
{
    if (is_admin()) {
        return true;
    }
    if ($order['customer_id'] !== null) {
        return is_logged_in() && (int) $order['customer_id'] === (int) $_SESSION['customer_id'];
    }
    return is_string($key) && $order['guest_key'] && hash_equals($order['guest_key'], $key);
}

function get_order_by_ref_ctr($invoice_no)
{
    $order = new order_class();
    return $order->get_order_by_ref($invoice_no);
}

function get_order_items_ctr($order_id)
{
    $order = new order_class();
    return $order->get_order_items($order_id);
}

function record_payment_ctr($order, $amount, $currency, $payment_ref)
{
    $order_obj = new order_class();
    return $order_obj->record_payment($order, $amount, $currency, $payment_ref);
}

// New order reference
function new_order_reference()
{
    return 'BB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}

// Check an order reference
function is_order_reference($ref)
{
    return is_string($ref) && preg_match('/^BB-\d{8}-[0-9A-F]{8}$/', $ref) === 1;
}

// Convert GHS to pesewas
function ghs_to_pesewas($amount)
{
    return (int) round(((float) $amount) * 100);
}

// Check if a fixed test amount is set
function paystack_demo_mode()
{
    return defined('PAYSTACK_DEMO_AMOUNT') && PAYSTACK_DEMO_AMOUNT !== null;
}

// The amount Paystack charges
function paystack_charge_amount($order_total)
{
    $amount = paystack_demo_mode() ? PAYSTACK_DEMO_AMOUNT : $order_total;
    return number_format((float) $amount, 2, '.', '');
}

// Check that a Paystack key is set
function paystack_is_configured()
{
    return defined('PAYSTACK_SECRET_KEY') && strpos(PAYSTACK_SECRET_KEY, 'sk_') === 0;
}

// Send a request to Paystack
function paystack_request($method, $path, $body = null)
{
    if (!function_exists('curl_init')) {
        error_log('Paystack: the PHP curl extension is not enabled.');
        return null;
    }

    $ch = curl_init('https://api.paystack.co' . $path);
    $headers = [
        'Authorization: Bearer ' . PAYSTACK_SECRET_KEY,
        'Content-Type: application/json',
        'Cache-Control: no-cache',
    ];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 30,
    ]);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    if ($response === false) {
        error_log('Paystack request failed: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }
    curl_close($ch);

    $data = json_decode($response, true);
    return is_array($data) ? $data : null;
}

// Start a payment
function paystack_initialize($email, $amount_ghs, $reference, $callback_url)
{
    $reply = paystack_request('POST', '/transaction/initialize', [
        'email'        => $email,
        'amount'       => ghs_to_pesewas($amount_ghs),
        'currency'     => PAYSTACK_CURRENCY,
        'reference'    => $reference,
        'callback_url' => $callback_url,
    ]);

    if (!$reply || empty($reply['status']) || empty($reply['data']['authorization_url'])) {
        error_log('Paystack initialize failed: ' . json_encode($reply));
        return null;
    }
    return $reply['data']['authorization_url'];
}

// Check a payment
function paystack_verify($reference)
{
    $reply = paystack_request('GET', '/transaction/verify/' . rawurlencode($reference));
    if (!$reply || empty($reply['status']) || !isset($reply['data'])) {
        error_log('Paystack verify failed: ' . json_encode($reply));
        return null;
    }
    return $reply['data'];
}
