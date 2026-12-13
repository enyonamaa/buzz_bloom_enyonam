<?php
// views/header.php
// Top of every page: logo and navigation.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as views/shop.php (customer pages)
// Independently developed: same as views/shop.php (customer pages)

require_once __DIR__ . '/../settings/core.php';
require_once __DIR__ . '/../controllers/cart_controller.php';

if (!isset($page_title)) {
    $page_title = 'Buzz & Bloom';
}

// Background drawings (turned off on the home page)
if (!isset($show_doodles)) {
    $show_doodles = true;
}

$cart_count = cart_count();
$theme = current_theme();
$other_theme = $theme === 'light' ? 'dark' : 'light';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Buzz &amp; Bloom</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>images/branding/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caprasimo&family=Great+Vibes&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body<?= $show_doodles ? ' class="doodles"' : '' ?>>

<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= BASE_URL ?>index.php">
            <img src="<?= BASE_URL ?>images/branding/logo.png" alt="">
            <img class="logo-word" src="<?= BASE_URL ?>images/branding/wordmark.png" alt="Buzz &amp; Bloom">
        </a>

        <nav class="main-nav">
            <a href="<?= BASE_URL ?>index.php">Home</a>
            <a href="<?= BASE_URL ?>views/shop.php">Shop</a>
            <a href="<?= BASE_URL ?>views/experience_request.php">Curated Experiences</a>
            <a href="<?= BASE_URL ?>views/cart.php">
                Cart<?php if ($cart_count > 0): ?> <span class="cart-count"><?= e($cart_count) ?></span><?php endif; ?>
            </a>

            <?php if (is_admin()): ?>
                <a href="<?= BASE_URL ?>admin/dashboard.php">Admin</a>
            <?php elseif (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>views/my_requests.php">My requests</a>
            <?php endif; ?>

            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>actions/logout_action.php">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>views/login.php">Login</a>
                <a class="btn btn-small" href="<?= BASE_URL ?>views/register.php">Register</a>
            <?php endif; ?>

            <form class="theme-switch" method="post" action="<?= BASE_URL ?>actions/theme_action.php">
                <input type="hidden" name="theme" value="<?= e($other_theme) ?>">
                <input type="hidden" name="return" value="<?= e(current_page_path()) ?>">
                <button type="submit" title="Switch to <?= e($other_theme) ?> mode" aria-label="Switch to <?= e($other_theme) ?> mode">
                    <?php if ($theme === 'light'): ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v3M12 19.5v3M1.5 12h3M19.5 12h3M4.6 4.6l2.1 2.1M17.3 17.3l2.1 2.1M4.6 19.4l2.1-2.1M17.3 6.7l2.1-2.1"/></svg>
                    <?php endif; ?>
                </button>
            </form>
        </nav>
    </div>
</header>

<main class="container">
