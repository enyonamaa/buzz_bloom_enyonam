<?php
// views/reset_password.php
// Reset password page.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/customer_controller.php';

$token = $_GET['token'] ?? '';
[$status] = check_reset_token_ctr($token);

$errors = $_SESSION['reset_errors'] ?? [];
unset($_SESSION['reset_errors']);

$page_title = 'Choose a new password';
require_once __DIR__ . '/header.php';
?>

<div class="form-card<?= $status === 'ok' ? '' : ' verify-card' ?>">
    <?php if ($status === 'ok'): ?>
        <h2>Choose a new password</h2>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>actions/reset_password_action.php" method="post" novalidate>
            <input type="hidden" name="token" value="<?= e($token) ?>">

            <label for="password">New password</label>
            <input type="password" id="password" name="password" aria-describedby="password-rules" autocomplete="new-password">

            <!-- Password strength bar -->
            <div class="pw-meter" id="pw-meter" hidden>
                <div class="pw-meter-track"><span class="pw-meter-fill"></span></div>
                <span class="pw-meter-label" aria-live="polite"></span>
            </div>
            <ul class="pw-rules hint" id="password-rules">
                <li data-rule="length">At least 8 characters</li>
                <li data-rule="upper">An uppercase letter</li>
                <li data-rule="lower">A lowercase letter</li>
                <li data-rule="digit">A number</li>
                <li data-rule="special">A special character (such as ! @ # $)</li>
            </ul>

            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">

            <button type="submit" class="btn">Save new password</button>
        </form>
    <?php else: ?>
        <div class="verify-icon verify-bad" aria-hidden="true">!</div>
        <?php if ($status === 'expired'): ?>
            <h2>This link has expired</h2>
            <p>Reset links work for <?= RESET_LINK_MINUTES ?> minutes. Ask for a new one below.</p>
        <?php else: ?>
            <h2>This link does not work</h2>
            <p>It may have been used already, or a newer link was sent after it. Ask for a new one below.</p>
        <?php endif; ?>
        <a class="btn" href="<?= BASE_URL ?>views/forgot_password.php">Send me a new link</a>
        <p style="text-align:center; margin: 20px 0 0;">
            <a href="<?= BASE_URL ?>views/login.php">Back to log in</a>
        </p>
    <?php endif; ?>
</div>

<?php if ($status === 'ok'): ?>
    <script src="<?= BASE_URL ?>js/password-strength.js" defer></script>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
