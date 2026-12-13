<?php
// views/login.php
// Login page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';

// Already logged in? Nothing to do here
if (is_logged_in()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// Page to go back to after logging in
if (isset($_GET['return']) && is_safe_return_path($_GET['return'])) {
    $_SESSION['after_login'] = $_GET['return'];
}

// Pick up (and clear) any messages
$error   = $_SESSION['login_error'] ?? '';
$success = $_SESSION['flash_success'] ?? '';
$old_email = $_SESSION['login_old_email'] ?? '';
unset($_SESSION['login_error'], $_SESSION['flash_success'], $_SESSION['login_old_email']);

$page_title = 'Login';
require_once __DIR__ . '/header.php';
?>

<div class="form-card">
    <h2>Welcome back</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>actions/login_action.php" method="post" novalidate>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($old_email) ?>" maxlength="100">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <p class="hint" style="margin-top: 6px;">
            <a href="<?= BASE_URL ?>views/forgot_password.php">Forgot your password?</a>
        </p>

        <button type="submit" class="btn">Log in</button>
    </form>

    <p style="text-align:center; margin: 20px 0 0;">
        New here? <a href="<?= BASE_URL ?>views/register.php">Create an account</a>
    </p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
