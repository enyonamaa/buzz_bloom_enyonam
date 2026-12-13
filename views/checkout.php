<?php
// views/checkout.php
// Checkout page.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/order_controller.php (payments group)
// Independently developed: same as controllers/order_controller.php (payments group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';
require_once __DIR__ . '/../controllers/order_controller.php';
require_once __DIR__ . '/../controllers/customer_controller.php';
require_once __DIR__ . '/../controllers/delivery_controller.php';

// Only drinks that are still on sale are ordered
$items = cart_items_on_sale(cart_items());

if (!$items) {
    $_SESSION['cart_error'] = 'Your cart has no drinks to check out.';
    header('Location: ' . BASE_URL . 'views/cart.php');
    exit;
}

$total       = cart_total($items);
$has_alcohol = cart_has_alcohol($items);
$guest       = !is_logged_in();

// Under-18 customers cannot buy alcoholic drinks
$under_18_block = !$guest && $has_alcohol && customer_is_under_18_ctr($_SESSION['customer_id']);

$errors = $_SESSION['checkout_errors'] ?? [];
$old    = $_SESSION['checkout_old'] ?? [];
unset($_SESSION['checkout_errors'], $_SESSION['checkout_old']);

// Saved delivery details
$delivery         = current_delivery();
$editing_delivery = !$delivery || isset($_GET['change_delivery']);
$delivery_errors  = $_SESSION['delivery_errors'] ?? [];
$delivery_old     = $_SESSION['delivery_old'] ?? $delivery ?? [];
unset($_SESSION['delivery_errors'], $_SESSION['delivery_old']);

// Fill in the customer's phone number
if (!isset($delivery_old['phone']) && !$guest) {
    $account = get_customer_by_email_ctr($_SESSION['customer_email']);
    $delivery_old['phone'] = $account['customer_contact'] ?? '';
}

$grand_total = $delivery ? $total + $delivery['fee'] : null;

$page_title = 'Checkout';
require_once __DIR__ . '/header.php';
?>

<p><a href="<?= BASE_URL ?>views/cart.php">&larr; Back to cart</a></p>

<div class="form-card form-card-wide">
    <h2>Checkout</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <table class="summary-table">
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e(drink_full_name($item)) ?> <span class="hint">× <?= (int) $item['qty'] ?></span></td>
                    <td class="num">GHS <?= e(number_format((float) $item['subtotal'], 2)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td>Drinks</td>
                <td class="num">GHS <?= e(number_format($total, 2)) ?></td>
            </tr>
            <tr>
                <td>Delivery<?= $delivery ? ' to ' . e($delivery['area_name']) : '' ?></td>
                <td class="num">
                    <?php if ($delivery): ?>
                        GHS <?= e(number_format($delivery['fee'], 2)) ?>
                    <?php else: ?>
                        <span class="hint">Choose your area below</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Total</th>
                <th class="num price"><?= $delivery ? 'GHS ' . e(number_format($grand_total, 2)) : '&ndash;' ?></th>
            </tr>
        </tfoot>
    </table>

    <?php if (!paystack_is_configured()): ?>
        <div class="alert alert-error">Online payment is not set up yet. Please try again later.</div>
    <?php elseif ($under_18_block): ?>
        <div class="alert alert-error">
            Your cart has alcoholic drinks, which can only be bought by customers aged 18 or over.
            Please remove them from your <a href="<?= BASE_URL ?>views/cart.php">cart</a> to continue.
        </div>
    <?php else: ?>
        <section class="delivery-box" id="delivery">
            <h3>Delivery</h3>
            <?php if ($editing_delivery): ?>
                <?php if ($delivery_errors): ?>
                    <div class="alert alert-error">
                        <?php foreach ($delivery_errors as $error): ?>
                            <div><?= e($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="hint">We deliver within Accra for now. The delivery fee depends on your area.</p>
                <form action="<?= BASE_URL ?>actions/delivery_action.php" method="post" novalidate>
                    <label for="area">Area</label>
                    <select id="area" name="area">
                        <option value="">Choose your area</option>
                        <?php foreach (delivery_area_options() as $key => $name): ?>
                            <option value="<?= e($key) ?>" <?= ($delivery_old['area'] ?? '') === $key ? 'selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="hint">Area not listed? We can&rsquo;t deliver there yet, but you can find us at one of our <a href="<?= BASE_URL ?>views/locations.php">stockists</a>.</p>

                    <label for="address">Street address or landmark</label>
                    <input type="text" id="address" name="address" maxlength="200" value="<?= e($delivery_old['address'] ?? '') ?>"
                           placeholder="e.g. House 12, behind the Total filling station">

                    <label for="phone">Phone number for the rider</label>
                    <input type="tel" id="phone" name="phone" maxlength="16" value="<?= e($delivery_old['phone'] ?? '') ?>">

                    <button type="submit" class="btn btn-outline">Calculate delivery fee</button>
                </form>
            <?php else: ?>
                <p class="delivery-summary">
                    <strong><?= e($delivery['area_name']) ?></strong> &middot; GHS <?= e(number_format($delivery['fee'], 2)) ?><br>
                    <?= e($delivery['address']) ?><br>
                    <span class="hint">Rider will call <?= e($delivery['phone']) ?></span>
                </p>
                <a href="<?= BASE_URL ?>views/checkout.php?change_delivery=1#delivery">Change delivery details</a>
            <?php endif; ?>
        </section>

        <?php if ($editing_delivery): ?>
            <p class="hint">Add your delivery details above to see your total and pay.</p>
        <?php else: ?>
        <form action="<?= BASE_URL ?>actions/checkout_action.php" method="post" novalidate>
            <?php if ($guest): ?>
                <p class="guest-note">
                    Checking out as a guest.
                    Have an account? <a href="<?= BASE_URL ?>views/login.php?return=views/checkout.php">Log in</a>
                </p>

                <label for="guest_name">Your name</label>
                <input type="text" id="guest_name" name="guest_name" maxlength="100" value="<?= e($old['guest_name'] ?? '') ?>">

                <label for="guest_email">Email</label>
                <input type="email" id="guest_email" name="guest_email" maxlength="100" value="<?= e($old['guest_email'] ?? '') ?>">
                <p class="hint">Paystack sends your receipt here.</p>

                <?php if ($has_alcohol): ?>
                    <label class="check-row">
                        <input type="checkbox" name="age_confirm" value="yes" <?= ($old['age_confirm'] ?? '') === 'yes' ? 'checked' : '' ?>>
                        I confirm I am 18 or over (your cart has alcoholic drinks)
                    </label>
                <?php endif; ?>
            <?php else: ?>
                <p class="hint">
                    The receipt will be sent to <strong><?= e($_SESSION['customer_email']) ?></strong>.
                </p>
            <?php endif; ?>

            <p class="hint">You will pay securely on Paystack, then come back here for your invoice.</p>
            <?php if (paystack_demo_mode()): ?>
                <p class="hint"><strong>Demo:</strong> this is a class project, so Paystack will only charge
                    GHS <?= e(paystack_charge_amount($grand_total)) ?> instead of GHS <?= e(number_format($grand_total, 2)) ?>.</p>
            <?php endif; ?>
            <button type="submit" class="btn">Pay GHS <?= e(paystack_charge_amount($grand_total)) ?> with Paystack</button>
        </form>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
