<?php
// views/register.php
// Registration page.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';

// Logged-in users do not need to register
if (is_logged_in()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// Errors and values from the last attempt
$errors = $_SESSION['reg_errors'] ?? [];
$old    = $_SESSION['reg_old'] ?? [];
unset($_SESSION['reg_errors'], $_SESSION['reg_old']);

// Print a value typed earlier
function old_value($old, $key)
{
    return e($old[$key] ?? '');
}

$page_title = 'Register';
require_once __DIR__ . '/header.php';
?>

<div class="form-card">
    <h2>Create your account</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>actions/register_action.php" method="post" novalidate>
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="<?= old_value($old, 'name') ?>" maxlength="100">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= old_value($old, 'email') ?>" maxlength="100">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" aria-describedby="password-rules">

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

        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password">

        <label for="contact">Phone number</label>
        <input type="tel" id="contact" name="contact" value="<?= old_value($old, 'contact') ?>" maxlength="16">

        <label for="dob">Date of birth</label>
        <input type="date" id="dob" name="dob" value="<?= old_value($old, 'dob') ?>">

        <button type="submit" class="btn">Create account</button>
    </form>

    <p style="text-align:center; margin: 20px 0 0;">
        Already have an account? <a href="<?= BASE_URL ?>views/login.php">Log in</a>
    </p>
</div>


<script src="<?= BASE_URL ?>js/password-strength.js" defer></script>

<?php require_once __DIR__ . '/footer.php'; ?>
