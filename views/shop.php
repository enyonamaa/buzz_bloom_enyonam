<?php
// views/shop.php
// Shop page with search, filters and pages.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: search, filters and pagination, safe output of text (escaping), shared page parts (header, footer, drink picture)
// Independently developed: page content and wording, layout and order of sections, navigation, the drinks and experiences shown

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/product_controller.php';

const SHOP_PER_PAGE = 12;

$filters = shop_filters_from_request($_GET);

$total = count_shop_products_ctr($filters);
$pages = max(1, (int) ceil($total / SHOP_PER_PAGE));
$page  = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$page  = min($page, $pages);

$products   = get_shop_products_ctr($filters, SHOP_PER_PAGE, ($page - 1) * SHOP_PER_PAGE);
$categories = get_all_categories_ctr();

$filtering = $filters['q'] !== '' || $filters['cat'] || $filters['level'] !== '';
$return    = current_return_path('shop.php');

// Link to another page of results
function shop_page_url($filters, $page)
{
    $params = array_filter($filters + ['page' => $page > 1 ? $page : null]);
    return BASE_URL . 'views/shop.php' . ($params ? '?' . http_build_query($params) : '');
}

$page_title = 'Shop';
require_once __DIR__ . '/header.php';
?>

<h1>Shop drinks</h1>

<?php
// Cart messages for other drinks show at the top
$cart_for = (int) ($_SESSION['cart_for'] ?? 0);
unset($_SESSION['cart_for']);
$cart_for_on_page = $cart_for && in_array($cart_for, array_map('intval', array_column($products, 'product_id')), true);
if (!$cart_for_on_page) {
    require __DIR__ . '/cart_messages.php';
}
?>

<div class="shop-layout">
    <aside class="filters">
        <form action="<?= BASE_URL ?>views/shop.php" method="get">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" maxlength="100" value="<?= e($filters['q']) ?>"
                   placeholder="Name or keyword">

            <label for="cat">Category</label>
            <select id="cat" name="cat">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['cat_id']) ?>" <?= $filters['cat'] === (int) $category['cat_id'] ? 'selected' : '' ?>>
                        <?= e($category['cat_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Strength</label>
            <div class="radio-stack">
                <label><input type="radio" name="level" value="" <?= $filters['level'] === '' ? 'checked' : '' ?>> All strengths</label>
                <?php foreach (ALCOHOL_LEVELS as $level => [$level_name, $level_meaning]): ?>
                    <label>
                        <input type="radio" name="level" value="<?= e($level) ?>" <?= $filters['level'] === $level ? 'checked' : '' ?>>
                        <span><?= e($level_name) ?> <span class="hint-inline"><?= e(strtolower($level_meaning)) ?></span></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn">Apply</button>
            <?php if ($filtering): ?>
                <p class="clear-filters"><a href="<?= BASE_URL ?>views/shop.php">Clear filters</a></p>
            <?php endif; ?>
        </form>
    </aside>

    <section>
        <p class="result-count">
            <?= $total === 1 ? '1 drink' : e($total) . ' drinks' ?>
            <?php if ($filters['q'] !== ''): ?>
                matching &ldquo;<?= e($filters['q']) ?>&rdquo;
            <?php endif; ?>
        </p>

        <?php if (!$products): ?>
            <div class="empty-state">
                <?php if ($filtering): ?>
                    <p>No drinks match your search. Try fewer filters or a different word.</p>
                    <a class="btn btn-outline" href="<?= BASE_URL ?>views/shop.php">See all drinks</a>
                <?php else: ?>
                    <p>No drinks are on sale yet. Please check back soon.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php $url = BASE_URL . 'views/product.php?id=' . (int) $product['product_id']; ?>
                    <article class="product-card" id="drink-<?= (int) $product['product_id'] ?>">
                        <?php
                        // House drinks flip; other drinks link to their page
                        $art_link = $url;
                        require __DIR__ . '/drink_art.php';
                        ?>
                        <div class="info">
                            <p class="meta">
                                <?= e($product['cat_name']) ?>
                                <?php if ($product['volume_ml']): ?> · <?= e($product['volume_ml']) ?> ml<?php endif; ?>
                            </p>
                            <h3><a href="<?= $url ?>"><?= e($product['product_title']) ?></a></h3>
                            <p class="level-line">
                                <span class="badge level-<?= e($product['alcohol_level']) ?>"><?= e(alcohol_level_name($product['alcohol_level'])) ?></span>
                                <span class="hint-inline"><?= e(strtolower(ALCOHOL_LEVELS[$product['alcohol_level']][1] ?? '')) ?></span>
                            </p>
                            <div class="card-bottom">
                                <span class="price">GHS <?= e(number_format((float) $product['product_price'], 2)) ?></span>
                                <?php if ($product['is_alcoholic']): ?>
                                    <span class="badge badge-18" title="Contains alcohol: 18+ only">18+</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($cart_for_on_page && (int) $product['product_id'] === $cart_for): ?>
                                <div class="card-message"><?php require __DIR__ . '/cart_messages.php'; ?></div>
                            <?php endif; ?>
                            <form action="<?= BASE_URL ?>actions/add_to_cart_action.php" method="post">
                                <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                                <input type="hidden" name="qty" value="1">
                                <input type="hidden" name="return" value="<?= e($return) ?>">
                                <button type="submit" class="btn btn-small btn-block">Add to cart</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pagination" aria-label="Pages">
                    <?php if ($page > 1): ?>
                        <a href="<?= e(shop_page_url($filters, $page - 1)) ?>">&larr; Previous</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= e(shop_page_url($filters, $i)) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($page < $pages): ?>
                        <a href="<?= e(shop_page_url($filters, $page + 1)) ?>">Next &rarr;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
