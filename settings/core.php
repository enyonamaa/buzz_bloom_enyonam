<?php
// settings/core.php
// Session and shared helper functions.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: same as settings/db_cred.php (settings)
// Independently developed: same as settings/db_cred.php (settings)

require_once __DIR__ . '/db_cred.php';

// Start the session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// True if a customer is logged in
function is_logged_in()
{
    return isset($_SESSION['customer_id']);
}

// True if the logged-in user is an admin
function is_admin()
{
    return is_logged_in()
        && isset($_SESSION['user_role'])
        && $_SESSION['user_role'] === 'admin';
}

// Send anyone who is not an admin back to the home page
function require_admin()
{
    if (!is_admin()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

// Print text safely
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Check that a return page is one of ours
function is_safe_return_path($path)
{
    return is_string($path)
        && preg_match('#^views/[a-z_]+\.php(\?[A-Za-z0-9_=&%+.\-]*)?$#', $path) === 1;
}

// The current page
function current_return_path($page)
{
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $path = 'views/' . $page . ($query !== '' ? '?' . $query : '');
    return is_safe_return_path($path) ? $path : 'views/' . $page;
}

// ---------- Light / dark mode ----------
// Light is the default
const THEMES = ['light', 'dark'];

function current_theme()
{
    $theme = $_COOKIE['theme'] ?? '';
    return in_array($theme, THEMES, true) ? $theme : 'light';
}

// The current page, for the theme switch
function current_page_path()
{
    $base = parse_url(BASE_URL, PHP_URL_PATH);
    $uri  = $_SERVER['REQUEST_URI'] ?? '';
    $path = strpos($uri, $base) === 0 ? substr($uri, strlen($base)) : '';
    return is_safe_page_path($path) ? $path : 'index.php';
}

// Check that a return page is one of ours
function is_safe_page_path($path)
{
    return is_string($path)
        && preg_match('#^(index\.php|(views|admin)/[a-z_]+\.php)(\?[A-Za-z0-9_=&%+.\-]*)?$#', $path) === 1;
}

// ---------- Social media ----------
const SOCIAL_LINKS = [
    'Instagram' => 'https://www.instagram.com/_buzznbloom',
    'TikTok'    => 'https://www.tiktok.com/@_buzznbloom',
];
