<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/auth.php';

// Counts
$doctorCount    = (int) $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$articleCount   = (int) $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$specialtyCount = (int) $pdo->query("SELECT COUNT(*) FROM specialties")->fetchColumn();
$availCount     = (int) $pdo->query("SELECT COUNT(*) FROM doctors WHERE available = 1")->fetchColumn();

// Latest 5 doctors
$recentDoctors  = $pdo->query("SELECT id, name, specialty, available FROM doctors ORDER BY id DESC LIMIT 5")->fetchAll();
// Latest 5 articles
$recentArticles = $pdo->query("SELECT id, title, cat, date FROM articles ORDER BY id DESC LIMIT 5")->fetchAll();

$adminTitle = 'داشبورد';
$adminPage  = 'dashboard';

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

include __DIR__ . '/layout.php';
?>

<div class="admin-stats">
  <div class="admin-stat-card">
    <div class="stat-icon">🩺</div>
    <div class="stat-value"><?= $doctorCount ?></div>
    <div class="stat-label">پزشک ثبت‌شده</div>
  </div>
  <div class="admin-stat-card">
    <div class="stat-icon">✅</div>
    <div class="stat-value"><?= $availCount ?></div>
    <div class="stat-label">پزشک با نوبت</div>
  </div>
  <div class="admin-stat-card">
    <div class="stat-icon">📰</div>
    <div class="stat-value"><?= $articleCount ?></div>
    <div class="stat-label">مقاله</div>
  </div>
  <div class="admin-stat-card">
    <div class="stat-icon">📋</div>
    <div class="stat-value"><?= $specialtyCount ?></div>
    <div class="stat-label">تخصص</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;flex-wrap:wrap;">

  <div class="admin-card">
    <div class="admin-card-head">
      <h2>آخرین پزشکان</h2>
      <a href="<?= BASE ?>/admin/doctors" class="btn btn-ghost btn-sm">مشاهده همه</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr><th>#</th><th>نام</th><th>تخصص</th><th>وضعیت</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentDoctors as $d): ?>
          <tr>
            <td><?= $d['id'] ?></td>
            <td><?= h($d['name']) ?></td>
            <td><?= h($d['specialty']) ?></td>
            <td><?= $d['available'] ? '<span class="badge badge-green">نوبت دارد</span>' : '<span class="badge badge-red">نوبت ندارد</span>' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <h2>آخرین مقالات</h2>
      <a href="<?= BASE ?>/admin/articles" class="btn btn-ghost btn-sm">مشاهده همه</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr><th>#</th><th>عنوان</th><th>دسته‌بندی</th><th>تاریخ</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentArticles as $a): ?>
          <tr>
            <td><?= $a['id'] ?></td>
            <td><?= h(mb_substr($a['title'], 0, 28)) ?>…</td>
            <td><span class="badge badge-blue"><?= h($a['cat']) ?></span></td>
            <td style="font-size:12px;color:var(--text-muted);"><?= h($a['date']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include __DIR__ . '/layout_foot.php'; ?>
