<?php
$title       = 'صفحه یافت نشد';
$description = 'صفحه مورد نظر یافت نشد. لطفاً آدرس را بررسی کنید یا به صفحه اصلی بازگردید.';

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div style="text-align:center;padding:100px 20px;">
  <div style="font-size:80px;margin-bottom:20px;">🔍</div>
  <h1 style="font-size:36px;margin-bottom:12px;">صفحه یافت نشد</h1>
  <p style="color:var(--text-muted);margin-bottom:28px;">صفحه‌ای که دنبالش هستی وجود ندارد یا جابجا شده.</p>
  <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
    <a href="<?= BASE ?>/"        class="btn btn-primary">🏠 برگشت به خانه</a>
    <a href="<?= BASE ?>/doctors" class="btn btn-ghost">پیدا کردن پزشک</a>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
