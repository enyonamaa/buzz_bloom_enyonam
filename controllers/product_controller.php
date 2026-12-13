<?php
// controllers/product_controller.php
// Drink functions used by the pages.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: safe image upload (file type and size checks, unique file names), validation shared by the add and edit forms, built-in bottle photo when no image is uploaded
// Independently developed: drink details (name, category, price, strength, volume, description, alcohol or not) and the admin rules for drinks

require_once __DIR__ . '/../classes/product_class.php';
require_once __DIR__ . '/category_controller.php';

// Folder for drink images
const PRODUCT_IMAGE_DIR = 'images/products/';
const PRODUCT_IMAGE_MAX_BYTES = 2 * 1024 * 1024; // 2 MB

// The three strengths
const ALCOHOL_LEVELS = [
    'none' => ['Chill Zone',   'No alcohol'],
    'low'  => ['Easy Breeze', 'Low alcohol'],
    'high' => ['E Don Cast',   'High alcohol'],
];

// Name of a strength
function alcohol_level_name($level)
{
    return ALCOHOL_LEVELS[$level][0] ?? '';
}

// Name of a strength with a description
function alcohol_level_label($level)
{
    if (!isset(ALCOHOL_LEVELS[$level])) {
        return '';
    }
    [$name, $meaning] = ALCOHOL_LEVELS[$level];
    return $name . ' (' . strtolower($meaning) . ')';
}

// Drink name with its strength
function drink_full_name($row)
{
    $level = alcohol_level_name($row['alcohol_level'] ?? '');
    return $level === '' ? $row['product_title'] : $row['product_title'] . ': ' . $level;
}

// Star colour for each drink
const DRINK_STAR_COLOURS = [
    'sankofa'       => 'magenta',
    'sweetsymphony' => 'orange',
    'paradisepunch' => 'gold',
];

// Star colour for a drink
function drink_star_colour($product)
{
    $name = preg_replace('/[^a-z]/', '', strtolower((string) $product['product_title']));
    foreach (DRINK_STAR_COLOURS as $key => $colour) {
        if (strpos($name, $key) !== false) {
            return $colour;
        }
    }
    $colours = array_values(DRINK_STAR_COLOURS);
    return $colours[(int) $product['product_id'] % count($colours)];
}

// Built-in bottle photos
const DRINK_PHOTO_FLAVOURS = [
    'sankofa'       => 'sankofa',
    'sweetsymphony' => 'sweet-symphony',
    'paradisepunch' => 'paradise-punch',
];
const DRINK_PHOTO_LEVELS = [
    'none' => 'chill-zone',
    'low'  => 'easy-breeze',
    'high' => 'e-don-cast',
];

// Image to show for a drink
function drink_image($row)
{
    if (!empty($row['product_image'])) {
        return $row['product_image'];
    }
    $flavour = drink_flavour_key($row);
    $level   = DRINK_PHOTO_LEVELS[$row['alcohol_level'] ?? ''] ?? null;
    if ($flavour === null || $level === null) {
        return null;
    }
    $path = 'images/drinks/' . DRINK_PHOTO_FLAVOURS[$flavour] . '-' . $level . '.png';
    return is_file(__DIR__ . '/../' . $path) ? $path : null;
}

// Which house flavour a drink is
function drink_flavour_key($row)
{
    $name = preg_replace('/[^a-z]/', '', strtolower((string) ($row['product_title'] ?? '')));
    foreach (array_keys(DRINK_PHOTO_FLAVOURS) as $key) {
        if (strpos($name, $key) !== false) {
            return $key;
        }
    }
    return null;
}

// Ingredients of each house flavour
const DRINK_BASE_INGREDIENTS = [
    'sankofa'       => ['Hibiscus', 'Spices', 'Fruit Juice'],
    'sweetsymphony' => ['Apple Juice', 'Strawberry Syrup'],
    'paradisepunch' => ['Lemonade', 'Apple Juice', 'Passion Syrup'],
];

// Vodka shots for each strength
const VODKA_SHOTS = ['none' => 0, 'low' => 3, 'high' => 8];

// Ingredient list for a drink
function drink_ingredients($row)
{
    $flavour = drink_flavour_key($row);
    $level   = $row['alcohol_level'] ?? '';
    if ($flavour === null || !isset(VODKA_SHOTS[$level])) {
        return null;
    }
    $list  = DRINK_BASE_INGREDIENTS[$flavour];
    $shots = VODKA_SHOTS[$level];
    if ($shots > 0) {
        $list[] = $shots . ' Vodka Shots';
    }
    return $list;
}

function add_product_ctr($p, $image)
{
    $product = new product_class();
    return $product->add_product($p, $image);
}

function update_product_ctr($id, $p, $image)
{
    $product = new product_class();
    return $product->update_product($id, $p, $image);
}

function set_product_active_ctr($id, $active)
{
    $product = new product_class();
    return $product->set_product_active($id, $active);
}

function get_product_ctr($id)
{
    $product = new product_class();
    return $product->get_product($id);
}

function get_all_products_admin_ctr()
{
    $product = new product_class();
    return $product->get_all_products_admin();
}

function get_shop_products_ctr($filters, $limit, $offset)
{
    $product = new product_class();
    return $product->get_shop_products($filters, $limit, $offset);
}

function count_shop_products_ctr($filters)
{
    $product = new product_class();
    return $product->count_shop_products($filters);
}

function get_shop_product_ctr($id)
{
    $product = new product_class();
    return $product->get_shop_product($id);
}

// Read the shop filters
function shop_filters_from_request($get)
{
    $int = function ($value) {
        $n = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $n ? $n : 0;
    };

    $q    = is_string($get['q'] ?? null) ? trim($get['q']) : '';
    $level = $get['level'] ?? '';

    return [
        'q'     => mb_substr($q, 0, 100),
        'cat'   => $int($get['cat'] ?? ''),
        'level' => is_string($level) && isset(ALCOHOL_LEVELS[$level]) ? $level : '',
    ];
}

// Check the drink form
function validate_product_input($post)
{
    $errors = [];

    $title    = trim($post['title'] ?? '');
    $price    = trim($post['price'] ?? '');
    $desc     = trim($post['desc'] ?? '');
    $keywords = trim($post['keywords'] ?? '');
    $cat      = filter_var($post['cat'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $level    = $post['level'] ?? '';
    $volume   = trim($post['volume'] ?? '');

    if (strlen($title) < 2 || strlen($title) > 200) {
        $errors[] = 'Please enter the drink name (2 to 200 characters).';
    }

    // Check the price
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price) || (float) $price <= 0) {
        $errors[] = 'Please enter a price in GHS greater than 0, for example 45 or 45.50.';
    }

    if (strlen($desc) > 500) {
        $errors[] = 'The description can be at most 500 characters.';
    }

    if (strlen($keywords) > 100) {
        $errors[] = 'The keywords can be at most 100 characters.';
    }

    if (!$cat || !get_category_ctr($cat)) {
        $errors[] = 'Please choose a category.';
    }

    if (!is_string($level) || !isset(ALCOHOL_LEVELS[$level])) {
        $errors[] = 'Please choose the strength: Chill Zone, Easy Breeze or E Don Cast.';
        $level = '';
    }

    // Volume is optional; if given it must be a whole number of millilitres
    $volume_ml = null;
    if ($volume !== '') {
        $volume_ml = filter_var($volume, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20000]]);
        if ($volume_ml === false) {
            $errors[] = 'Volume must be a whole number of millilitres between 1 and 20000.';
            $volume_ml = null;
        }
    }

    $clean = [
        'title'     => $title,
        'price'     => $price,
        'desc'      => $desc === '' ? null : $desc,
        'keywords'  => $keywords === '' ? null : $keywords,
        'cat'       => $cat ?: 0,
        'level'     => $level,
        // These strengths contain alcohol
        'alcoholic' => $level === 'low' || $level === 'high' ? 1 : 0,
        'volume'    => $volume_ml,
    ];

    return [$clean, $errors];
}

// Go back to the drink form with the errors
function product_back_to_form($url, $errors)
{
    $_SESSION['prod_errors'] = $errors;
    $_SESSION['prod_old'] = array_map('trim', array_intersect_key(
        array_filter($_POST, 'is_string'),
        array_flip(['title', 'price', 'desc', 'keywords', 'cat', 'level', 'volume'])
    ));
    header('Location: ' . $url);
    exit;
}

// Check if an image was chosen
function product_image_was_sent($file)
{
    return isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE;
}

// Check and save an uploaded image
function save_product_image($file)
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return [null, 'Please choose one image file.'];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
        || ($file['error'] === UPLOAD_ERR_OK && $file['size'] > PRODUCT_IMAGE_MAX_BYTES)) {
        return [null, 'The image is too large. Please use one under 2 MB.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return [null, 'The image did not upload. Please try again.'];
    }

    // Check the file type from its contents
    $info = @getimagesize($file['tmp_name']);
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($allowed[$info[2]])) {
        return [null, 'The image must be a JPG, PNG or WebP file.'];
    }

    $name = 'drink_' . bin2hex(random_bytes(8)) . '.' . $allowed[$info[2]];
    $path = PRODUCT_IMAGE_DIR . $name;

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {
        return [null, 'Could not save the image. Check that the images/products folder exists and is writable on the server.'];
    }

    return [$path, null];
}

// Delete a drink image
function delete_product_image($path)
{
    if (!$path || strpos($path, PRODUCT_IMAGE_DIR) !== 0) {
        return;
    }
    $full = __DIR__ . '/../' . PRODUCT_IMAGE_DIR . basename($path);
    if (is_file($full)) {
        @unlink($full);
    }
}
