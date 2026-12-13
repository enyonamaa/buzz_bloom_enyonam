<?php
// views/cart.php
// The cart page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';

$items = cart_items();
$total = cart_total($items);

// Drinks that have been hidden
$unavailable = array_filter($items, function ($item) {
    return !$item['is_active'];
});
$can_checkout = count($items) > count($unavailable);

// Ask before removing a drink
$confirm_id = filter_var($_GET['remove'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;

$on_cart_page = true;
$page_title = 'Your cart';
require_once __DIR__ . '/header.php';
?>

<h1>Your cart</h1>

<?php require __DIR__ . '/cart_messages.php'; ?>

<?php if (!$items): ?>
    <div class="empty-state">
        <p>Your cart is empty.</p>
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Browse drinks</a>
    </div>
<?php else: ?>
    <?php if ($unavailable): ?>
        <div class="alert alert-error">
            Some drinks in your cart are no longer on sale. They are not included in the total. Please remove them.
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th colspan="2">Drink</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr id="item-<?= (int) $item['product_id'] ?>"
                        class="<?= $item['is_active'] ? '' : 'row-hidden' ?> <?= $confirm_id === (int) $item['product_id'] ? 'row-confirm' : '' ?>">
                        <td style="width: 84px;">
                            <?php if (drink_image($item)): ?>
                                <img class="thumb" src="<?= BASE_URL . e(drink_image($item)) ?>" alt="">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($item['is_active']): ?>
                                <a class="cart-name" href="<?= BASE_URL ?>views/product.php?id=<?= (int) $item['product_id'] ?>">
                                    <?= e(drink_full_name($item)) ?>
                                </a>
                            <?php else: ?>
                                <?= e(drink_full_name($item)) ?>
                                <div class="hint">No longer available</div>
                            <?php endif; ?>
                            <?php if ($item['volume_ml']): ?>
                                <div class="hint"><?= e($item['volume_ml']) ?> ml</div>
                            <?php endif; ?>
                        </td>
                        <td>GHS <?= e(number_format((float) $item['product_price'], 2)) ?></td>
                        <td>
                            <?php if ($item['is_active']): ?>
                                <form class="qty-form" action="<?= BASE_URL ?>actions/update_cart_action.php" method="post" novalidate>
                                    <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                    <label class="visually-hidden" for="qty-<?= (int) $item['product_id'] ?>">Quantity</label>
                                    <input type="number" id="qty-<?= (int) $item['product_id'] ?>" name="qty"
                                           value="<?= (int) $item['qty'] ?>" min="1" max="99">
                                    <button type="submit" class="link-button">Update</button>
                                </form>
                            <?php else: ?>
                                <?= (int) $item['qty'] ?>
                            <?php endif; ?>
                        </td>
                        <td class="price">
                            <?= $item['is_active'] ? 'GHS ' . e(number_format((float) $item['subtotal'], 2)) : '—' ?>
                        </td>
                        <td class="actions">
                            <?php if ($confirm_id === (int) $item['product_id']): ?>
                                <div class="confirm-remove">
                                    <span>Remove this drink?</span>
                                    <form action="<?= BASE_URL ?>actions/remove_from_cart_action.php" method="post">
                                        <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                        <input type="hidden" name="confirm" value="yes">
                                        <button type="submit" class="btn btn-small">Yes, remove</button>
                                    </form>
                                    <a href="<?= BASE_URL ?>views/cart.php">Cancel</a>
                                </div>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>views/cart.php?remove=<?= (int) $item['product_id'] ?>#item-<?= (int) $item['product_id'] ?>">Remove</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary">
        <a href="<?= BASE_URL ?>views/shop.php">&larr; Continue shopping</a>
        <div>
            <p class="cart-total">Total <span class="price">GHS <?= e(number_format($total, 2)) ?></span></p>
            <p class="hint">Delivery within Accra is added at checkout, based on your area.</p>
            <?php if ($can_checkout): ?>
                <a class="btn" href="<?= BASE_URL ?>views/checkout.php">Checkout</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
