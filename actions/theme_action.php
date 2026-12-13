<?php
// actions/theme_action.php
// Switches between light and dark mode.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as actions/add_category_action.php (action files)
// Independently developed: same as actions/add_category_action.php (action files)

require_once __DIR__ . '/../settings/core.php';

$theme  = $_POST['theme'] ?? '';
$return = $_POST['return'] ?? '';

if (in_array($theme, THEMES, true)) {
    setcookie('theme', $theme, [
        'expires'  => time() + 365 * 24 * 60 * 60,
        'path'     => parse_url(BASE_URL, PHP_URL_PATH),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

header('Location: ' . BASE_URL . (is_safe_page_path($return) ? $return : 'index.php'));
exit;
