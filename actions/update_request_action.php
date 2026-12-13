<?php
// actions/update_request_action.php
// Updates an experience request (admin only).
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/experience_controller.php';

require_admin();

$list = BASE_URL . 'admin/requests.php';

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $list);
    exit;
}

$id = filter_var($_POST['request_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

// The request must exist
if (!$id || !get_request_ctr($id)) {
    $_SESSION['requests_errors'] = ['That request could not be found.'];
    header('Location: ' . $list);
    exit;
}

$back = $list . '?edit=' . $id;

[$update, $errors] = validate_request_update($_POST);

if ($errors) {
    $_SESSION['requests_errors'] = $errors;
    $_SESSION['requests_old'] = [
        'status'       => $_POST['status'] ?? '',
        'quoted_price' => trim($_POST['quoted_price'] ?? ''),
        'admin_note'   => trim($_POST['admin_note'] ?? ''),
    ];
    header('Location: ' . $back);
    exit;
}

if (update_request_ctr($id, $update['status'], $update['quoted_price'], $update['admin_note'])) {
    $_SESSION['requests_success'] = 'Request #' . $id . ' is now ' . strtolower(request_status_label($update['status'])) . '.';
    header('Location: ' . $list);
} else {
    $_SESSION['requests_errors'] = ['Something went wrong while saving the request. Please try again.'];
    $_SESSION['requests_old'] = $update;
    header('Location: ' . $back);
}
exit;
