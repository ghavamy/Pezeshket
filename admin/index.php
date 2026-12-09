<?php
declare(strict_types=1);

// ── Bootstrap ─────────────────────────────────────────────────
require_once __DIR__ . '/../db.php';

// Define BASE the same way the main index.php does,
// but we're one level deeper so SCRIPT_NAME is /Pezeshket/admin/index.php
// dirname twice gives /Pezeshket  (the site root, not /Pezeshket/admin)
if (!defined('BASE')) {
    // Walk up two levels: admin/index.php → admin/ → Pezeshket/
    $_base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE', $_base === '.' ? '' : $_base);
}

// ── Routing ───────────────────────────────────────────────────
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri  = rtrim($uri, '/') ?: '/';

// Strip BASE + /admin prefix so we match the sub-path only
$prefix = BASE . '/admin';
$sub = '';
if (strpos($uri, $prefix) === 0) {
    $sub = substr($uri, strlen($prefix));
}
$sub = rtrim($sub, '/') ?: '/';

// ── Dispatch ──────────────────────────────────────────────────
if ($sub === '/login') {
    require __DIR__ . '/login.php';

} elseif ($sub === '/logout') {
    require __DIR__ . '/logout.php';

} elseif ($sub === '/' || $sub === '/dashboard') {
    require __DIR__ . '/dashboard.php';

} elseif ($sub === '/doctors') {
    require __DIR__ . '/doctors.php';

} elseif ($sub === '/articles') {
    require __DIR__ . '/articles.php';

} elseif ($sub === '/specialties') {
    require __DIR__ . '/specialties.php';

} elseif ($sub === '/settings') {
    require __DIR__ . '/settings.php';

} else {
    http_response_code(404);
    echo '<h1>404 — صفحه یافت نشد</h1>';
}
