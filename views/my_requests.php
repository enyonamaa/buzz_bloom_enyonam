<?php
// views/my_requests.php
// A customer's experience requests.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/experience_controller.php';

if (!is_logged_in()) {
    header('Location: ' . BASE_URL . 'views/login.php?return=views/my_requests.php');
    exit;
}

if (is_admin()) {
    header('Location: ' . BASE_URL . 'admin/requests.php');
    exit;
}

$success = $_SESSION['request_success'] ?? '';
unset($_SESSION['request_success']);

$requests = get_customer_requests_ctr($_SESSION['customer_id']);

$page_title = 'My requests';
require_once __DIR__ . '/header.php';
?>

<div class="page-head">
    <h1>My requests</h1>
    <a class="btn btn-small" href="<?= BASE_URL ?>views/experience_request.php">New request</a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if (!$requests): ?>
    <div class="empty-state">
        <p>You have not requested a curated experience yet.</p>
        <a class="btn" href="<?= BASE_URL ?>views/experience_request.php">Request one</a>
    </div>
<?php else: ?>
    <div class="request-list">
        <?php foreach ($requests as $r): ?>
            <article class="request-card">
                <header class="request-head">
                    <div>
                        <h3><?= e($r['event_type']) ?></h3>
                        <p class="hint">Request #<?= e($r['request_id']) ?> · sent <?= e(request_date($r['created_at'])) ?></p>
                    </div>
                    <span class="badge badge-<?= e($r['status']) ?>"><?= e(request_status_label($r['status'])) ?></span>
                </header>

                <p class="status-line"><?= e(REQUEST_STATUSES[$r['status']][1] ?? '') ?></p>

                <dl class="details">
                    <dt>Date</dt>
                    <dd><?= e(request_date($r['event_date'])) ?></dd>
                    <dt>Location</dt>
                    <dd><?= e($r['event_location']) ?></dd>
                    <dt>Guests</dt>
                    <dd><?= e($r['guest_count']) ?></dd>
                    <?php if ($r['drink_preferences'] !== null): ?>
                        <dt>Drinks</dt>
                        <dd><?= nl2br(e($r['drink_preferences'])) ?></dd>
                    <?php endif; ?>
                    <?php if ($r['budget'] !== null): ?>
                        <dt>Your budget</dt>
                        <dd>GHS <?= e(number_format((float) $r['budget'], 2)) ?></dd>
                    <?php endif; ?>
                    <?php if ($r['notes'] !== null): ?>
                        <dt>Your notes</dt>
                        <dd><?= nl2br(e($r['notes'])) ?></dd>
                    <?php endif; ?>
                    <?php if ($r['quoted_price'] !== null): ?>
                        <dt>Our quote</dt>
                        <dd class="price">GHS <?= e(number_format((float) $r['quoted_price'], 2)) ?></dd>
                    <?php endif; ?>
                </dl>

                <?php if ($r['admin_note'] !== null): ?>
                    <div class="admin-note">
                        <span>Note from Buzz &amp; Bloom</span>
                        <p><?= nl2br(e($r['admin_note'])) ?></p>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
