<?php
// controllers/cart_controller.php
// Cart functions for logged-in customers and guests.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: guest carts kept in the session, moving a guest cart into the account at login, handling drinks hidden after being added, alcohol-in-cart check
// Independently developed: cart features (add, change quantity, remove after confirming, running total) and the rules for what can be bought

require_once __DIR__ . '/../classes/cart_class.php';
require_once __DIR__ . '/product_controller.php';

/* ---------- Logged-in customers ---------- */

function add_to_cart_ctr($customer_id, $product_id, $qty, $ip)
{
    $cart = new cart_class();
    return $cart->add_to_cart($customer_id, $product_id, $qty, $ip);
}

function update_cart_qty_ctr($customer_id, $product_id, $qty)
{
    $cart = new cart_class();
    return $cart->update_cart_qty($customer_id, $product_id, $qty);
}

function remove_from_cart_ctr($customer_id, $product_id)
{
    $cart = new cart_class();
    return $cart->remove_from_cart($customer_id, $product_id);
}

function get_cart_item_ctr($customer_id, $product_id)
{
    $cart = new cart_class();
    return $cart->get_cart_item($customer_id, $product_id);
}

function get_cart_items_ctr($customer_id)
{
    $cart = new cart_class();
    return $cart->get_cart_items($customer_id);
}

function get_cart_count_ctr($customer_id)
{
    $cart = new cart_class();
    return $cart->get_cart_count($customer_id);
}

/* ---------- Guests ---------- */

// The guest's cart
function guest_cart()
{
    $cart = $_SESSION['guest_cart'] ?? [];
    return is_array($cart) ? $cart : [];
}

function client_ip()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/* ---------- Either kind of cart ---------- */

// Add a drink to the cart
function cart_add($product_id, $qty)
{
    if (is_logged_in()) {
        return add_to_cart_ctr($_SESSION['customer_id'], $product_id, $qty, client_ip());
    }
    $cart = guest_cart();
    $cart[$product_id] = min(($cart[$product_id] ?? 0) + $qty, cart_class::MAX_QTY);
    $_SESSION['guest_cart'] = $cart;
    return true;
}

// Check if a drink is in the cart
function cart_has($product_id)
{
    if (is_logged_in()) {
        return (bool) get_cart_item_ctr($_SESSION['customer_id'], $product_id);
    }
    return isset(guest_cart()[$product_id]);
}

function cart_set_qty($product_id, $qty)
{
    if (is_logged_in()) {
        return update_cart_qty_ctr($_SESSION['customer_id'], $product_id, $qty);
    }
    $cart = guest_cart();
    $cart[$product_id] = $qty;
    $_SESSION['guest_cart'] = $cart;
    return true;
}

function cart_remove($product_id)
{
    if (is_logged_in()) {
        return remove_from_cart_ctr($_SESSION['customer_id'], $product_id);
    }
    $cart = guest_cart();
    unset($cart[$product_id]);
    $_SESSION['guest_cart'] = $cart;
    return true;
}

// All drinks in the cart
function cart_items()
{
    if (is_logged_in()) {
        return get_cart_items_ctr($_SESSION['customer_id']);
    }
    $cart = new cart_class();
    return $cart->get_guest_cart_items(guest_cart());
}

// Number of drinks in the cart
function cart_count()
{
    if (is_logged_in()) {
        return get_cart_count_ctr($_SESSION['customer_id']);
    }
    return array_sum(guest_cart());
}

function cart_clear_guest()
{
    unset($_SESSION['guest_cart']);
}

// Move a guest's cart into their account
function cart_merge_guest_into($customer_id)
{
    foreach (guest_cart() as $product_id => $qty) {
        add_to_cart_ctr($customer_id, (int) $product_id, (int) $qty, client_ip());
    }
    cart_clear_guest();
}

// Cart total for drinks still on sale
function cart_total($items)
{
    $pesewas = 0;
    foreach ($items as $item) {
        if ($item['is_active']) {
            $pesewas += (int) round(((float) $item['subtotal']) * 100);
        }
    }
    return $pesewas / 100;
}

// Drinks still on sale
function cart_items_on_sale($items)
{
    return array_values(array_filter($items, function ($item) {
        return $item['is_active'];
    }));
}

// Check for alcoholic drinks
function cart_has_alcohol($items)
{
    foreach ($items as $item) {
        if ($item['is_alcoholic']) {
            return true;
        }
    }
    return false;
}
