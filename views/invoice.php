<?php
// views/invoice.php
// Invoice page for one order.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/order_controller.php';

$ref = $_GET['ref'] ?? '';
$ref = is_order_reference($ref) ? $ref : '';
$key = is_string($_GET['key'] ?? null) ? $_GET['key'] : '';

$order = $ref ? get_order_by_ref_ctr($ref) : false;

if (!$order || !can_view_order($order, $key)) {
    // Log in first, then come back
    if (!is_logged_in() && $key === '') {
        $_SESSION['after_login'] = 'views/invoice.php' . ($ref ? '?ref=' . $ref : '');
        $_SESSION['flash_success'] = 'Please log in to see your invoice.';
        header('Location: ' . BASE_URL . 'views/login.php');
        exit;
    }
    $order = false;
}

$guest_order = $order && $order['customer_id'] === null;

$items = $order ? get_order_items_ctr($order['order_id']) : [];

$success = $_SESSION['invoice_success'] ?? '';
unset($_SESSION['invoice_success']);

if (!$order) {
    http_response_code(404);
}

$page_title = $order ? 'Invoice ' . $order['invoice_no'] : 'Invoice not found';
require_once __DIR__ . '/header.php';
?>

<?php if (!$order): ?>
    <div class="empty-state">
        <h1>Invoice not found</h1>
        <p>We could not find that order. If you checked out as a guest, use the full invoice link from your order.</p>
        <a class="btn" href="<?= BASE_URL ?>views/shop.php">Back to the shop</a>
    </div>
<?php else: ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($guest_order && !is_admin()): ?>
        <div class="alert alert-success">
            You checked out as a guest, so this page&rsquo;s address is the only way back to your invoice.
            Bookmark it or copy it now.
        </div>
    <?php endif; ?>

    <article class="invoice">
        <header class="invoice-head">
            <div>
                <h1>Invoice</h1>
                <p class="hint">Buzz &amp; Bloom · Cocktails and mocktails on the go</p>
            </div>
            <span class="badge <?= $order['order_status'] === 'paid' ? 'badge-paid' : 'badge-alcohol' ?>">
                <?= $order['order_status'] === 'paid' ? 'Paid' : 'Not paid' ?>
            </span>
        </header>

        <dl class="details invoice-details">
            <dt>Order reference</dt>
            <dd><?= e($order['invoice_no']) ?></dd>
            <dt>Order date</dt>
            <dd><?= e(date('j F Y', strtotime($order['order_date']))) ?></dd>
            <dt>Customer</dt>
            <dd>
                <?= e($order['customer_name']) ?> (<?= e($order['customer_email']) ?>)
                <?php if ($guest_order): ?><span class="hint">· guest</span><?php endif; ?>
            </dd>
            <?php if ($order['delivery_area']): ?>
                <dt>Deliver to</dt>
                <dd>
                    <?= e($order['delivery_area']) ?>, Accra<br>
                    <?= e($order['delivery_address']) ?><br>
                    <span class="hint">Phone: <?= e($order['delivery_phone']) ?></span>
                </dd>
            <?php endif; ?>
            <?php if ($order['payment_date']): ?>
                <dt>Paid on</dt>
                <dd><?= e(date('j F Y', strtotime($order['payment_date']))) ?> via Paystack</dd>
                <?php if ((float) $order['payment_amount'] !== (float) $order['order_total']): ?>
                    <dt>Amount paid</dt>
                    <dd>GHS <?= e(number_format((float) $order['payment_amount'], 2)) ?> <span class="hint">(class project demo)</span></dd>
                <?php endif; ?>
            <?php endif; ?>
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Drink</th>
                        <th class="num">Price</th>
                        <th class="num">Qty</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <?= e(drink_full_name($item)) ?>
                                <?php if ($item['volume_ml']): ?><span class="hint"> · <?= e($item['volume_ml']) ?> ml</span><?php endif; ?>
                            </td>
                            <td class="num">GHS <?= e(number_format((float) $item['unit_price'], 2)) ?></td>
                            <td class="num"><?= (int) $item['qty'] ?></td>
                            <td class="num">GHS <?= e(number_format((float) $item['subtotal'], 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <?php if ($order['delivery_area']): ?>
                        <tr>
                            <td colspan="3">Drinks</td>
                            <td class="num">GHS <?= e(number_format((float) $order['order_total'] - (float) $order['delivery_fee'], 2)) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3">Delivery to <?= e($order['delivery_area']) ?></td>
                            <td class="num">GHS <?= e(number_format((float) $order['delivery_fee'], 2)) ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <th colspan="3">Total</th>
                        <th class="num price">GHS <?= e(number_format((float) $order['order_total'], 2)) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if ($order['order_status'] !== 'paid'): ?>
            <p class="alert alert-error">This order has not been paid.</p>
        <?php endif; ?>
    </article>

    <div class="invoice-actions">
        <a href="<?= BASE_URL ?>views/shop.php">&larr; Continue shopping</a>
        <button type="button" class="btn btn-outline" onclick="window.print()">Print invoice</button>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
