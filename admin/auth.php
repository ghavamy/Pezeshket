<?php
/**
 * Shared admin auth guard.
 * Include at the top of every admin page (after BASE is defined).
 */

// If accessed directly (not through index.php router), define BASE ourselves.
if (!defined('BASE')) {
    $_base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE', $_base === '.' ? '' : $_base);
}

// Also ensure $pdo is available if this file is hit directly
if (!isset($pdo)) {
    require_once __DIR__ . '/../db.php';
}

// Admin credentials — keep in sync with login.php
if (!defined('ADMIN_USERNAME'))      define('ADMIN_USERNAME',      'admin');
if (!defined('ADMIN_PASSWORD_HASH')) define('ADMIN_PASSWORD_HASH', '$2y$12$H3Iv1JAiCADfvLdCLRko9.kSKyGceJ/UmoHboFbAkwUct/KrOsPYa');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: ' . BASE . '/admin/login');
    exit;
}
