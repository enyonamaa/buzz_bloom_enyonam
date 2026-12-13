<?php
// admin/requests.php
// Admin page for experience requests.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as admin/category.php (admin pages)
// Independently developed: same as admin/category.php (admin pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/experience_controller.php';

require_admin();

// Messages from the action file
$errors  = $_SESSION['requests_errors'] ?? [];
$success = $_SESSION['requests_success'] ?? '';
$old     = $_SESSION['requests_old'] ?? null;
unset($_SESSION['requests_errors'], $_SESSION['requests_success'], $_SESSION['requests_old']);

// Filter by status
$status = $_GET['status'] ?? '';
if (!array_key_exists($status, REQUEST_STATUSES)) {
    $status = '';
}

// Load the request being edited
$editing = null;
if (isset($_GET['edit'])) {
    $edit_id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $editing = $edit_id ? get_request_ctr($edit_id) : false;
    if (!$editing) {
        $errors[] = 'That request could not be found.';
        $editing = null;
    }
}

$requests = get_all_requests_ctr($status);
$counts   = count_requests_by_status_ctr();
$all      = array_sum($counts);

// Values for the update form
if ($editing) {
    $form = $old ?? [
        'status'       => $editing['status'],
        'quoted_price' => $editing['quoted_price'] ?? '',
        'admin_note'   => $editing['admin_note'] ?? '',
    ];
}

$money = fn ($amount) => $amount === null ? '—' : 'GHS ' . number_format((float) $amount, 2);

$page_title = 'Experience requests';
require_once __DIR__ . '/../views/header.php';
?>

<p><a href="<?= BASE_URL ?>admin/dashboard.php">&larr; Back to dashboard</a></p>

<h1>Experience requests</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($errors && !$editing): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <div><?= e($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($editing): ?>
    <div class="form-card form-card-wide request-answer">
        <header class="request-head">
            <div>
                <h2>Request #<?= e($editing['request_id']) ?>: <?= e($editing['event_type']) ?></h2>
                <p class="hint">Sent <?= e(request_date($editing['created_at'])) ?></p>
            </div>
            <span class="badge badge-<?= e($editing['status']) ?>"><?= e(request_status_label($editing['status'])) ?></span>
        </header>

        <dl class="details">
            <dt>Customer</dt>
            <dd>
                <?= e($editing['customer_name']) ?><br>
                <a href="mailto:<?= e($editing['customer_email']) ?>"><?= e($editing['customer_email']) ?></a>
                · <?= e($editing['customer_contact']) ?>
            </dd>
            <dt>Date</dt>
            <dd><?= e(request_date($editing['event_date'])) ?></dd>
            <dt>Location</dt>
            <dd><?= e($editing['event_location']) ?></dd>
            <dt>Guests</dt>
            <dd><?= e($editing['guest_count']) ?></dd>
            <dt>Drinks</dt>
            <dd><?= $editing['drink_preferences'] !== null ? nl2br(e($editing['drink_preferences'])) : '<span class="hint">None given</span>' ?></dd>
            <dt>Budget</dt>
            <dd><?= $editing['budget'] !== null ? e($money($editing['budget'])) : '<span class="hint">None given</span>' ?></dd>
            <dt>Notes</dt>
            <dd><?= $editing['notes'] !== null ? nl2br(e($editing['notes'])) : '<span class="hint">None</span>' ?></dd>
        </dl>

        <h3>Answer the request</h3>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>actions/update_request_action.php" method="post" novalidate>
            <input type="hidden" name="request_id" value="<?= e($editing['request_id']) ?>">

            <div class="form-row">
                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <?php foreach (REQUEST_STATUSES as $value => [$label]): ?>
                            <option value="<?= e($value) ?>" <?= $form['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="quoted_price">Quoted price in GHS</label>
                    <input type="text" id="quoted_price" name="quoted_price" inputmode="decimal"
                           value="<?= e($form['quoted_price']) ?>" placeholder="e.g. 2500">
                </div>
            </div>
            <p class="hint">A price is needed once a request is quoted or confirmed.</p>

            <label for="admin_note">Note to the customer (optional)</label>
            <textarea id="admin_note" name="admin_note" rows="4" maxlength="500"
                      placeholder="e.g. Includes 120 sealed cups, two bartenders and delivery in Accra."><?= e($form['admin_note']) ?></textarea>
            <p class="hint">The customer sees this on their My requests page.</p>

            <button type="submit" class="btn">Save</button>
        </form>
        <p style="text-align:center; margin: 20px 0 0;">
            <a href="<?= BASE_URL ?>admin/requests.php">Cancel</a>
        </p>
    </div>
<?php endif; ?>

<nav class="status-filter" aria-label="Filter by status">
    <a href="<?= BASE_URL ?>admin/requests.php" class="<?= $status === '' ? 'on' : '' ?>">All (<?= $all ?>)</a>
    <?php foreach (REQUEST_STATUSES as $value => [$label]): ?>
        <a href="<?= BASE_URL ?>admin/requests.php?status=<?= e($value) ?>" class="<?= $status === $value ? 'on' : '' ?>">
            <?= e($label) ?> (<?= $counts[$value] ?? 0 ?>)
        </a>
    <?php endforeach; ?>
</nav>

<?php if (!$requests): ?>
    <p><?= $status === '' ? 'No requests yet. They appear here when customers send them.' : 'No ' . e(strtolower(request_status_label($status))) . ' requests.' ?></p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th class="num">Guests</th>
                    <th class="num">Budget</th>
                    <th class="num">Quote</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                    <tr class="<?= $editing && (int) $editing['request_id'] === (int) $r['request_id'] ? 'row-confirm' : '' ?>">
                        <td><?= e($r['request_id']) ?></td>
                        <td><?= e($r['event_type']) ?><div class="hint"><?= e($r['event_location']) ?></div></td>
                        <td><?= e($r['customer_name']) ?><div class="hint"><?= e($r['customer_email']) ?></div></td>
                        <td style="white-space:nowrap"><?= e(request_date($r['event_date'])) ?></td>
                        <td class="num"><?= e($r['guest_count']) ?></td>
                        <td class="num"><?= e($money($r['budget'])) ?></td>
                        <td class="num price"><?= e($money($r['quoted_price'])) ?></td>
                        <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(request_status_label($r['status'])) ?></span></td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>admin/requests.php?edit=<?= e($r['request_id']) ?><?= $status !== '' ? '&amp;status=' . e($status) : '' ?>">
                                <?= $r['status'] === 'pending' ? 'Answer' : 'Update' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
