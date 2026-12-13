<?php
// views/cart_messages.php
// Shows cart messages.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

$cart_success = $_SESSION['cart_success'] ?? '';
$cart_error   = $_SESSION['cart_error'] ?? '';
unset($_SESSION['cart_success'], $_SESSION['cart_error'], $_SESSION['cart_for']);
?>
<?php if ($cart_success): ?>
    <div class="alert alert-success">
        <?= e($cart_success) ?>
        <?php if (empty($on_cart_page)): ?>
            <a href="<?= BASE_URL ?>views/cart.php">View cart</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if ($cart_error): ?>
    <div class="alert alert-error"><?= e($cart_error) ?></div>
<?php endif; ?>
