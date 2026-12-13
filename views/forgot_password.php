<?php
// views/forgot_password.php
// Forgot password page.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';

// Already logged in? Nothing to do here
if (is_logged_in()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// Pick up (and clear) any messages
$error   = $_SESSION['forgot_error'] ?? '';
$success = $_SESSION['forgot_success'] ?? '';
$old_email = $_SESSION['forgot_old_email'] ?? ($_SESSION['login_old_email'] ?? '');
unset($_SESSION['forgot_error'], $_SESSION['forgot_success'], $_SESSION['forgot_old_email']);

$page_title = 'Forgot your password';
require_once __DIR__ . '/header.php';
?>

<div class="form-card">
    <h2>Forgot your password?</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <p class="hint">Enter the email you registered with and we will send you a link to choose a new password.</p>

    <form action="<?= BASE_URL ?>actions/forgot_password_action.php" method="post" novalidate>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($old_email) ?>" maxlength="100">

        <button type="submit" class="btn">Send reset link</button>
    </form>

    <p style="text-align:center; margin: 20px 0 0;">
        Remembered it? <a href="<?= BASE_URL ?>views/login.php">Back to log in</a>
    </p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
