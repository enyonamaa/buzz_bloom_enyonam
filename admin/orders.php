<?php
// admin/orders.php
// Admin page listing all orders.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as admin/category.php (admin pages)
// Independently developed: same as admin/category.php (admin pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/order_controller.php';

require_admin();

const ORDER_FILTERS = ['paid' => 'Paid (to deliver)', 'pending' => 'Not paid'];

$status = $_GET['status'] ?? 'paid';
if (!is_string($status) || ($status !== '' && !isset(ORDER_FILTERS[$status]))) {
    $status = 'paid';
}

$orders = get_all_orders_ctr($status);

$page_title = 'Orders';
require_once __DIR__ . '/../views/header.php';
?>

<h1>Orders</h1>

<nav class="status-filter" aria-label="Filter by status">
    <?php foreach (ORDER_FILTERS as $value => $label): ?>
        <a href="<?= BASE_URL ?>admin/orders.php?status=<?= e($value) ?>" class="<?= $status === $value ? 'on' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <a href="<?= BASE_URL ?>admin/orders.php?status=" class="<?= $status === '' ? 'on' : '' ?>">All</a>
</nav>

<?php if (!$orders): ?>
    <div class="empty-state"><p>No orders here yet.</p></div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Deliver to</th>
                    <th class="num">Delivery</th>
                    <th class="num">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <a href="<?= e(invoice_url($order + ['guest_key' => null])) ?>"><?= e($order['invoice_no']) ?></a>
                            <div class="hint"><?= e(date('j M Y', strtotime($order['order_date']))) ?></div>
                        </td>
                        <td>
                            <?= e($order['customer_name']) ?>
                            <div class="hint"><?= e($order['customer_email']) ?><?= $order['customer_id'] === null ? ' · guest' : '' ?></div>
                        </td>
                        <td>
                            <?php if ($order['delivery_area']): ?>
                                <strong><?= e($order['delivery_area']) ?></strong>
                                <div><?= e($order['delivery_address']) ?></div>
                                <div class="hint"><?= e($order['delivery_phone']) ?></div>
                            <?php else: ?>
                                <span class="hint">Not given</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">GHS <?= e(number_format((float) $order['delivery_fee'], 2)) ?></td>
                        <td class="num price">GHS <?= e(number_format((float) $order['order_total'], 2)) ?></td>
                        <td>
                            <span class="badge <?= $order['order_status'] === 'paid' ? 'badge-paid' : 'badge-alcohol' ?>">
                                <?= $order['order_status'] === 'paid' ? 'Paid' : 'Not paid' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
