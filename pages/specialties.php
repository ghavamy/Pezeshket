<?php
$title       = 'تخصص‌ها';
$description = 'مروری بر تخصص‌های پزشکی ارائه‌شده در پزشکت.';

$q   = trim($_GET['q'] ?? '');
$cat = $_GET['cat'] ?? '';

$allSpecialties = getSpecialties();
$cats = array_unique(array_column($allSpecialties, 'cat'));

$result = $allSpecialties;
if ($q)   $result = array_filter($result, fn($s) => mb_strpos($s['name'], $q) !== false || mb_strpos($s['desc'], $q) !== false);
if ($cat) $result = array_filter($result, fn($s) => $s['cat'] === $cat);

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>تخصص‌ها</span></div>
    <h1>همه تخصص‌های پزشکی</h1>
    <p>از میان <?= count($allSpecialties) ?>+ تخصص، پزشکان متخصص را پیدا کن</p>
  </div>
</div>

<div class="section">
  <div class="section-inner">
    <form action="<?= BASE ?>/specialties" method="GET" style="max-width:500px;margin:0 auto 32px;">
      <div class="search-box">
        <span style="font-size:18px;padding:6px;color:var(--text-muted);">🔍</span>
        <input type="text" name="q" placeholder="جست‌وجوی تخصص…" value="<?= h($q) ?>"
               style="flex:1;border:none;outline:none;font-family:inherit;font-size:14px;background:transparent;">
        <button type="submit" class="btn btn-primary btn-sm">جست‌وجو</button>
      </div>
    </form>

    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:32px;">
      <a href="<?= BASE ?>/specialties" class="faq-cat-btn <?= !$cat ? 'active' : '' ?>">همه</a>
      <?php foreach ($cats as $c): ?>
      <a href="<?= BASE ?>/specialties?cat=<?= urlencode($c) ?>" class="faq-cat-btn <?= $cat === $c ? 'active' : '' ?>"><?= h($c) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (count($result) === 0): ?>
    <p style="text-align:center;padding:40px;color:var(--text-muted);">تخصصی یافت نشد</p>
    <?php else: ?>
    <div class="spec-page-grid">
      <?php foreach ($result as $s): ?>
      <a href="<?= BASE ?>/doctors?specialty=<?= urlencode($s['name']) ?>" class="spec-page-card">
        <div class="big-icon"><?= $s['icon'] ?></div>
        <h3><?= h($s['name']) ?></h3>
        <p><?= h($s['desc']) ?></p>
        <span class="doc-count"><?= $s['count'] ?> پزشک</span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
