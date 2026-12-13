<?php
// actions/add_product_action.php
// Saves a new drink (admin only).
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/product_controller.php';

require_admin();

$back = BASE_URL . 'admin/product.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $back);
    exit;
}

// The upload was too large for the server
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $_SESSION['prod_errors'] = ['The image is too large. Please use one under 2 MB.'];
    header('Location: ' . $back);
    exit;
}

[$product, $errors] = validate_product_input($_POST);

if ($errors) {
    product_back_to_form($back, $errors);
}

// Save the image if one was chosen
$file = $_FILES['image'] ?? null;
$image = null;
if (product_image_was_sent($file)) {
    [$image, $image_error] = save_product_image($file);
    if ($image_error) {
        product_back_to_form($back, [$image_error]);
    }
}

// Save the drink
if (!add_product_ctr($product, $image)) {
    delete_product_image($image);
    product_back_to_form($back, ['Something went wrong while saving the drink. Please try again.']);
}

$_SESSION['prod_success'] = 'Drink "' . drink_full_name(['product_title' => $product['title'], 'alcohol_level' => $product['level']]) . '" was added.';
header('Location: ' . $back);
exit;
