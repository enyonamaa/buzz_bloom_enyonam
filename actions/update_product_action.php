<?php
// actions/update_product_action.php
// Updates a drink (admin only).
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

// The upload was too large for the server
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $_SESSION['prod_errors'] = ['The image is too large. Please use one under 2 MB. Your changes were not saved.'];
    header('Location: ' . $list);
    exit;
}

$id = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$existing = $id ? get_product_ctr($id) : false;

// The drink must exist
if (!$existing) {
    $_SESSION['prod_errors'] = ['That drink could not be found.'];
    header('Location: ' . $list);
    exit;
}

$back = $list . '?edit=' . $id;

[$product, $errors] = validate_product_input($_POST);

if ($errors) {
    product_back_to_form($back, $errors);
}

// Save the new image if one was chosen
$file = $_FILES['image'] ?? null;
$image = $existing['product_image'];
$new_image = null;

if (product_image_was_sent($file)) {
    [$new_image, $image_error] = save_product_image($file);
    if ($image_error) {
        product_back_to_form($back, [$image_error]);
    }
    $image = $new_image;
}

if (!update_product_ctr($id, $product, $image)) {
    delete_product_image($new_image);
    product_back_to_form($back, ['Something went wrong while saving the drink. Please try again.']);
}

// Delete the old image
if ($new_image) {
    delete_product_image($existing['product_image']);
}

$_SESSION['prod_success'] = 'Drink "' . drink_full_name(['product_title' => $product['title'], 'alcohol_level' => $product['level']]) . '" was updated.';
header('Location: ' . $list);
exit;
