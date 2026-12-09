<?php
declare(strict_types=1);

// db.php and BASE are already set by admin/index.php when routed normally.
// Guard for any edge case where this file is hit directly.
if (!defined('BASE')) {
    $_base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE', $_base === '.' ? '' : $_base);
}
if (!isset($pdo)) {
    require_once __DIR__ . '/../db.php';
}

// Credentials — single source of truth in auth.php; reuse constants if already defined.
if (!defined('ADMIN_USERNAME'))      define('ADMIN_USERNAME',      'admin');
if (!defined('ADMIN_PASSWORD_HASH')) define('ADMIN_PASSWORD_HASH', '$2y$12$H3Iv1JAiCADfvLdCLRko9.kSKyGceJ/UmoHboFbAkwUct/KrOsPYa');

if (session_status() === PHP_SESSION_NONE) session_start();

// Already logged in → go to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: ' . BASE . '/admin');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user === ADMIN_USERNAME && password_verify($pass, ADMIN_PASSWORD_HASH)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $user;
        session_regenerate_id(true);
        header('Location: ' . BASE . '/admin');
        exit;
    }
    $error = 'نام کاربری یا رمز عبور اشتباه است.';
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ورود به پنل مدیریت | پزشکت</title>
  <link rel="icon" type="image/png" href="<?= BASE ?>/images/لوگوی شرکت.png">
  <link rel="stylesheet" href="<?= BASE ?>/public/css/styles.css">
  <?php if (file_exists(__DIR__ . '/../public/css/palette.css')): ?>
  <link rel="stylesheet" href="<?= BASE ?>/public/css/palette.css">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= BASE ?>/admin/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-login-page">
  <div class="admin-login-card">
    <div style="text-align:center;margin-bottom:22px;">
      <a class="logo" href="<?= BASE ?>/" aria-label="پزشکت، صفحه اصلی" style="justify-content:center;display:flex;"><img src="<?= BASE ?>/images/لوگوی شرکت.png" alt="لوگوی پزشکت"></a>
    </div>
    <h2>پنل مدیریت</h2>
    <p class="subtitle">با حساب مدیریت وارد شوید</p>

    <?php if ($error): ?>
      <div class="admin-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE ?>/admin/login">
      <div class="admin-field" style="margin-bottom:16px;">
        <label for="username">نام کاربری</label>
        <input type="text" id="username" name="username" placeholder="admin"
               value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
               autocomplete="username" autofocus required>
      </div>
      <div class="admin-field" style="margin-bottom:24px;">
        <label for="password">رمز عبور</label>
        <input type="password" id="password" name="password" placeholder="••••••••"
               autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">ورود</button>
    </form>

    <p style="text-align:center;font-size:12px;color:var(--text-muted);margin-top:20px;">
      رمز پیش‌فرض: <code>password</code> &nbsp;|&nbsp; نام کاربری: <code>admin</code>
    </p>
  </div>
</div>
</body>
</html>
