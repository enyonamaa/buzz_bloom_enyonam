<?php
// views/product.php
// Single drink page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/product_controller.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = $id ? get_shop_product_ctr($id) : false;

if (!$product) {
    http_response_code(404);
}

$page_title = $product ? $product['product_title'] : 'Drink not found';
require_once __DIR__ . '/header.php';
?>

<p><a href="<?= BASE_URL ?>views/shop.php">&larr; Back to the shop</a></p>

<?php if (!$product): ?>
    <div class="empty-state">
        <h1>Drink not found</h1>
        <p>This drink doesn&rsquo;t exist or is no longer on sale.</p>
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Browse all drinks</a>
    </div>
<?php else: ?>
    <?php require __DIR__ . '/cart_messages.php'; ?>

    <div class="product-detail">
        <?php
        $art_link = null;
        require __DIR__ . '/drink_art.php';
        $ingredients = drink_ingredients($product);
        ?>

        <div>
            <p class="meta">
                <a href="<?= BASE_URL ?>views/shop.php?cat=<?= (int) $product['cat_id'] ?>"><?= e($product['cat_name']) ?></a>
            </p>
            <h1><?= e($product['product_title']) ?></h1>
            <p class="level-line">
                <span class="badge level-<?= e($product['alcohol_level']) ?>"><?= e(alcohol_level_name($product['alcohol_level'])) ?></span>
                <?php if ($product['is_alcoholic']): ?>
                    <span class="badge badge-18" title="Contains alcohol: 18+ only">18+</span>
                <?php endif; ?>
            </p>
            <p class="price price-large">GHS <?= e(number_format((float) $product['product_price'], 2)) ?></p>

            <dl class="details">
                <dt>Strength</dt>
                <dd>
                    <?= e(alcohol_level_label($product['alcohol_level'])) ?><?= $product['is_alcoholic'] ? ', 18+ only' : '' ?>
                </dd>
                <?php if ($product['volume_ml']): ?>
                    <dt>Volume</dt>
                    <dd><?= e($product['volume_ml']) ?> ml</dd>
                <?php endif; ?>
                <?php if ($ingredients): ?>
                    <dt>Ingredients</dt>
                    <dd><?= e(implode(', ', $ingredients)) ?></dd>
                <?php endif; ?>
            </dl>

            <?php if ($product['product_desc']): ?>
                <p class="description"><?= nl2br(e($product['product_desc'])) ?></p>
            <?php endif; ?>

            <form class="add-to-cart" action="<?= BASE_URL ?>actions/add_to_cart_action.php" method="post" novalidate>
                <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                <input type="hidden" name="return" value="<?= e(current_return_path('product.php')) ?>">
                <div>
                    <label for="qty">Quantity</label>
                    <input type="number" id="qty" name="qty" value="1" min="1" max="99">
                </div>
                <button type="submit" class="btn">Add to cart</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
