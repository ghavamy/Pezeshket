<?php
/**
 * Admin layout partial.
 * Variables expected before including:
 *   $adminTitle   – page title string
 *   $adminPage    – active sidebar key (dashboard|doctors|articles|specialties|settings)
 *
 * Usage:
 *   $adminTitle = 'داشبورد'; $adminPage = 'dashboard';
 *   include __DIR__ . '/layout.php';
 *   ... your page HTML ...
 *   include __DIR__ . '/layout_foot.php';
 */

$_b    = BASE;
$_bj   = json_encode(BASE);
$_user = htmlspecialchars($_SESSION['admin_user'] ?? 'admin', ENT_QUOTES, 'UTF-8');
$_pt   = htmlspecialchars($adminTitle ?? 'پنل مدیریت', ENT_QUOTES, 'UTF-8');

$_navLinks = [
    ['href' => BASE . '/admin',             'icon' => '📊', 'label' => 'داشبورد',  'key' => 'dashboard'],
    ['href' => BASE . '/admin/doctors',     'icon' => '🩺', 'label' => 'پزشکان',   'key' => 'doctors'],
    ['href' => BASE . '/admin/articles',    'icon' => '📰', 'label' => 'مقالات',    'key' => 'articles'],
    ['href' => BASE . '/admin/specialties', 'icon' => '📋', 'label' => 'تخصص‌ها',  'key' => 'specialties'],
    ['href' => BASE . '/admin/settings',    'icon' => '🎨', 'label' => 'تنظیمات',  'key' => 'settings'],
];
$_ap = $adminPage ?? '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $_pt ?> | پنل مدیریت پزشکت</title>
  <link rel="icon" type="image/png" href="<?= $_b ?>/images/لوگوی شرکت.png">
  <link rel="stylesheet" href="<?= $_b ?>/public/css/styles.css">
  <?php if (file_exists(__DIR__ . '/../public/css/palette.css')): ?>
  <link rel="stylesheet" href="<?= $_b ?>/public/css/palette.css?v=<?= filemtime(__DIR__ . '/../public/css/palette.css') ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= $_b ?>/admin/css/admin.css">
  <script>const BASE = <?= $_bj ?>;</script>
</head>
<body class="admin-body">

<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-logo">
      <a href="<?= $_b ?>/" class="logo" target="_blank" aria-label="پزشکت، صفحه اصلی"><img src="<?= $_b ?>/images/لوگوی شرکت.png" alt="لوگوی پزشکت"></a>
      <span class="admin-label">پنل مدیریت</span>
    </div>
    <nav class="admin-nav">
      <?php foreach ($_navLinks as $_l): ?>
        <a href="<?= $_l['href'] ?>" class="admin-nav-item <?= $_ap === $_l['key'] ? 'active' : '' ?>">
          <span class="admin-nav-icon"><?= $_l['icon'] ?></span>
          <span><?= $_l['label'] ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-footer">
      <a href="<?= $_b ?>/" target="_blank" class="admin-nav-item">
        <span class="admin-nav-icon">🌐</span><span>مشاهده سایت</span>
      </a>
      <a href="<?= $_b ?>/admin/logout" class="admin-nav-item admin-nav-logout">
        <span class="admin-nav-icon">🚪</span><span>خروج</span>
      </a>
    </div>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <button class="admin-menu-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')" aria-label="منو">☰</button>
      <h1 class="admin-page-title"><?= $_pt ?></h1>
      <span class="admin-user-badge">👤 <?= $_user ?></span>
    </div>
    <div class="admin-content">
