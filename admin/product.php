<?php
// admin/product.php
// Admin page for drinks.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as admin/category.php (admin pages)
// Independently developed: same as admin/category.php (admin pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/product_controller.php';

require_admin();

// Messages from the action files
$errors  = $_SESSION['prod_errors'] ?? [];
$success = $_SESSION['prod_success'] ?? '';
$old     = $_SESSION['prod_old'] ?? null;
unset($_SESSION['prod_errors'], $_SESSION['prod_success'], $_SESSION['prod_old']);

// Editing? Load the drink being edited
$editing = null;
if (isset($_GET['edit'])) {
    $edit_id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $editing = $edit_id ? get_product_ctr($edit_id) : false;
    if (!$editing) {
        $errors[] = 'That drink could not be found.';
        $editing = null;
    }
}

// Values for the form
if ($old !== null) {
    $v = $old;
} elseif ($editing) {
    $v = [
        'title'     => $editing['product_title'],
        'price'     => $editing['product_price'],
        'desc'      => $editing['product_desc'],
        'keywords'  => $editing['product_keywords'],
        'cat'       => $editing['product_cat'],
        'level'     => $editing['alcohol_level'],
        'volume'    => $editing['volume_ml'],
    ];
} else {
    $v = ['volume' => 350]; // default bottle size
}
$val = function ($key) use ($v) {
    return e($v[$key] ?? '');
};

$categories = get_all_categories_ctr();
$products   = get_all_products_admin_ctr();

$page_title = 'Drinks';
require_once __DIR__ . '/../views/header.php';
?>

<p><a href="<?= BASE_URL ?>admin/dashboard.php">&larr; Back to dashboard</a></p>

<div class="form-card form-card-wide">
    <h2><?= $editing ? 'Edit drink' : 'Add a drink' ?></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$categories): ?>
        <p>
            Before adding drinks, create at least one
            <a href="<?= BASE_URL ?>admin/category.php">category</a>.
        </p>
    <?php else: ?>
        <form action="<?= BASE_URL ?>actions/<?= $editing ? 'update_product_action.php' : 'add_product_action.php' ?>"
              method="post" enctype="multipart/form-data">

            <?php if ($editing): ?>
                <input type="hidden" name="product_id" value="<?= e($editing['product_id']) ?>">
            <?php endif; ?>

            <label for="title">Drink name</label>
            <input type="text" id="title" name="title" maxlength="200" value="<?= $val('title') ?>"
                   placeholder="e.g. Hibiscus Sunset">

            <div class="form-row">
                <div>
                    <label for="price">Price (GHS)</label>
                    <input type="text" id="price" name="price" inputmode="decimal" value="<?= $val('price') ?>"
                           placeholder="e.g. 45.00">
                </div>
                <div>
                    <label for="volume">Volume in ml (optional)</label>
                    <input type="text" id="volume" name="volume" inputmode="numeric" value="<?= $val('volume') ?>"
                           placeholder="e.g. 350">
                </div>
            </div>

            <label for="cat">Category</label>
            <select id="cat" name="cat">
                <option value="">Choose a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['cat_id']) ?>"
                        <?= (string) ($v['cat'] ?? '') === (string) $category['cat_id'] ? 'selected' : '' ?>>
                        <?= e($category['cat_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Strength</label>
            <div class="radio-row radio-levels">
                <?php foreach (ALCOHOL_LEVELS as $level => [$level_name, $level_meaning]): ?>
                    <label>
                        <input type="radio" name="level" value="<?= e($level) ?>" <?= ($v['level'] ?? '') === $level ? 'checked' : '' ?>>
                        <span><?= e($level_name) ?> <span class="hint-inline"><?= e(strtolower($level_meaning)) ?></span></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="hint">
                Add each strength of a flavour as its own drink with the same name, e.g. three drinks called
                "Sankofa", one for each strength, each with its own price. Easy Breeze and E Don Cast are sold to over-18s only.
            </p>

            <label for="desc">Description (optional)</label>
            <textarea id="desc" name="desc" rows="4" maxlength="500"><?= $val('desc') ?></textarea>

            <label for="keywords">Search keywords (optional)</label>
            <input type="text" id="keywords" name="keywords" maxlength="100" value="<?= $val('keywords') ?>"
                   placeholder="e.g. hibiscus, fruity, sobolo">

            <label for="image"><?= $editing ? ($editing['product_image'] ? 'Replace image (optional)' : 'Image (optional)') : 'Image (optional)' ?></label>
            <?php if ($editing && $editing['product_image']): ?>
                <img class="current-image" src="<?= BASE_URL . e($editing['product_image']) ?>" alt="Current image">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <p class="hint">
                JPG, PNG or WebP, up to 2 MB. A PNG of the bottle with a transparent background looks best in front of the star.
                Without an image, Sankofa, Sweet Symphony and Paradise Punch show their built-in bottle photo; other drinks show a placeholder.
            </p>

            <button type="submit" class="btn"><?= $editing ? 'Save changes' : 'Add drink' ?></button>
        </form>

        <?php if ($editing): ?>
            <p style="text-align:center; margin: 20px 0 0;">
                <a href="<?= BASE_URL ?>admin/product.php">Cancel</a>
            </p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<h2 style="margin-top: 56px;">All drinks</h2>

<?php if (!$products): ?>
    <p>No drinks yet. Add your first one above.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 84px;">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Strength</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr class="<?= $product['is_active'] ? '' : 'row-hidden' ?>">
                        <td>
                            <?php if (drink_image($product)): ?>
                                <img class="thumb" src="<?= BASE_URL . e(drink_image($product)) ?>" alt="">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= e($product['product_title']) ?>
                            <?php if ($product['volume_ml']): ?>
                                <div class="hint"><?= e($product['volume_ml']) ?> ml</div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($product['cat_name']) ?></td>
                        <td class="price">GHS <?= e(number_format((float) $product['product_price'], 2)) ?></td>
                        <td><span class="badge level-<?= e($product['alcohol_level']) ?>"><?= e(alcohol_level_name($product['alcohol_level'])) ?></span></td>
                        <td><?= $product['is_active'] ? 'In shop' : 'Hidden' ?></td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>admin/product.php?edit=<?= e($product['product_id']) ?>">Edit</a>
                            <form action="<?= BASE_URL ?>actions/toggle_product_action.php" method="post">
                                <input type="hidden" name="product_id" value="<?= e($product['product_id']) ?>">
                                <input type="hidden" name="active" value="<?= $product['is_active'] ? '0' : '1' ?>">
                                <button type="submit" class="link-button"><?= $product['is_active'] ? 'Hide' : 'Show' ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
