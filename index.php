<?php
declare(strict_types=1);

// ── Helpers ──────────────────────────────────────────────────
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function qs(array $params): string { return http_build_query($params); }
function stars(float $r): string {
    $full  = (int) round($r);
    $empty = 5 - $full;
    return str_repeat('★', $full) . str_repeat('☆', $empty);
}
function fmtFee(int $fee): string {
    return number_format($fee);
}

// ── Load data ─────────────────────────────────────────────────
require_once __DIR__ . '/data/doctors.php';
require_once __DIR__ . '/data/articles.php';
require_once __DIR__ . '/data/specialties.php';

// ── Base path ─────────────────────────────────────────────────
// Auto-detects the subfolder the site lives in.
// e.g. if deployed at  example.com/pezeshket/  → BASE = '/pezeshket'
//      if deployed at  example.com/            → BASE = ''
// SCRIPT_NAME is always /…/index.php, so dirname() gives the folder.
$_base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('BASE', $_base === '.' ? '' : $_base);

// ── Routing ───────────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// Strip BASE prefix so route matching is always against bare paths
$path = BASE === '' ? $uri : preg_replace('#^' . preg_quote(BASE, '#') . '#', '', $uri);
$path = rtrim($path, '/') ?: '/';

// ── Dispatch ──────────────────────────────────────────────────
ob_start();

if ($path === '/') {
    require __DIR__ . '/pages/home.php';

} elseif (preg_match('#^/doctors/(\d+)$#', $path, $m)) {
    $doctorId = (int)$m[1];
    require __DIR__ . '/pages/doctor-profile.php';

} elseif ($path === '/doctors') {
    require __DIR__ . '/pages/doctors.php';

} elseif ($path === '/specialties') {
    require __DIR__ . '/pages/specialties.php';

} elseif (preg_match('#^/articles/(\d+)$#', $path, $m)) {
    $articleId = (int)$m[1];
    require __DIR__ . '/pages/article-single.php';

} elseif ($path === '/articles') {
    require __DIR__ . '/pages/articles.php';

} elseif ($path === '/online-consult') {
    require __DIR__ . '/pages/online-consult.php';

} elseif ($path === '/about') {
    require __DIR__ . '/pages/about.php';

} elseif ($path === '/contact') {
    require __DIR__ . '/pages/contact.php';

} elseif ($path === '/faq') {
    require __DIR__ . '/pages/faq.php';

} elseif ($path === '/login') {
    require __DIR__ . '/pages/login.php';

} elseif ($path === '/register') {
    require __DIR__ . '/pages/register.php';

} elseif ($path === '/api/appointment' && $method === 'POST') {
    require __DIR__ . '/pages/api-appointment.php';

} elseif ($path === '/api/newsletter' && $method === 'POST') {
    header('Location: ' . BASE . '/articles');
    exit;

// ── Admin routes ──────────────────────────────────────────────
} elseif ($path === '/admin/login') {
    // Login handles its own session — no auth guard here
    require __DIR__ . '/admin/login.php';

} elseif ($path === '/admin/logout') {
    require __DIR__ . '/admin/logout.php';

} elseif (preg_match('#^/admin(/.*)?$#', $path)) {
    // All other /admin/* routes require auth (guard is inside each file)
    $adminSub = preg_replace('#^/admin/?#', '', $path) ?: 'dashboard';
    $allowed  = ['dashboard', 'doctors', 'articles', 'specialties', 'settings'];
    // map bare /admin → dashboard
    if ($adminSub === '' || $adminSub === 'index') $adminSub = 'dashboard';
    if (in_array($adminSub, $allowed, true)) {
        require __DIR__ . '/admin/' . $adminSub . '.php';
    } else {
        http_response_code(404);
        require __DIR__ . '/pages/404.php';
    }

} else {
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
}

ob_end_flush();
