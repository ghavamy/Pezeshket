<?php
$title       = 'پزشکان';
$description = 'لیست پزشکان متخصص برای دریافت نوبت آنلاین و مشاوره. بر اساس تخصص، شهر و امتیاز فیلتر و مرتب‌سازی کنید.';

$q         = trim($_GET['q'] ?? '');
$specialty = $_GET['specialty'] ?? '';
$city      = $_GET['city'] ?? '';
$sort      = $_GET['sort'] ?? 'rating';

$allDoctors    = getDoctors();
$specialtyList = getSpecialtyList();
$cityList      = getCityList();

$result = $allDoctors;
if ($q)         $result = array_filter($result, fn($d) => mb_strpos($d['name'], $q) !== false || mb_strpos($d['specialty'], $q) !== false);
if ($specialty) $result = array_filter($result, fn($d) => $d['specialty'] === $specialty);
if ($city)      $result = array_filter($result, fn($d) => $d['city'] === $city);

usort($result, match($sort) {
    'exp'      => fn($a, $b) => $b['exp']    <=> $a['exp'],
    'fee_asc'  => fn($a, $b) => $a['fee']    <=> $b['fee'],
    'fee_desc' => fn($a, $b) => $b['fee']    <=> $a['fee'],
    default    => fn($a, $b) => $b['rating'] <=> $a['rating'],
});

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>پزشکان</span></div>
    <h1>پیدا کردن پزشک</h1>
    <p>از میان <?= count($allDoctors) ?> پزشک متخصص، بهترین را برای خودت انتخاب کن</p>
  </div>
</div>

<div class="section">
  <div class="section-inner">
    <form class="filter-bar" method="GET" action="<?= BASE ?>/doctors">
      <div class="filter-group" style="flex:2;">
        <label>جست‌وجو</label>
        <input type="text" name="q" placeholder="نام پزشک یا تخصص…" value="<?= h($q) ?>">
      </div>
      <div class="filter-group">
        <label>تخصص</label>
        <select name="specialty">
          <option value="">همه تخصص‌ها</option>
          <?php foreach ($specialtyList as $s): ?>
          <option value="<?= h($s) ?>" <?= $specialty === $s ? 'selected' : '' ?>><?= h($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label>شهر</label>
        <select name="city">
          <option value="">همه شهرها</option>
          <?php foreach ($cityList as $c): ?>
          <option value="<?= h($c) ?>" <?= $city === $c ? 'selected' : '' ?>><?= h($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label>مرتب‌سازی</label>
        <select name="sort">
          <option value="rating"   <?= $sort === 'rating'   ? 'selected' : '' ?>>بیشترین امتیاز</option>
          <option value="exp"      <?= $sort === 'exp'      ? 'selected' : '' ?>>بیشترین تجربه</option>
          <option value="fee_asc"  <?= $sort === 'fee_asc'  ? 'selected' : '' ?>>کمترین هزینه</option>
          <option value="fee_desc" <?= $sort === 'fee_desc' ? 'selected' : '' ?>>بیشترین هزینه</option>
        </select>
      </div>
      <div class="filter-group" style="min-width:auto;flex:none;">
        <label>&nbsp;</label>
        <button type="submit" class="btn btn-primary">اعمال فیلتر</button>
      </div>
    </form>

    <?php if ($q || $specialty || $city): ?>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;align-items:center;">
      <span style="font-size:13px;color:var(--text-muted);">فیلتر فعال:</span>
      <?php if ($q): ?>
        <span class="badge badge-blue">جست‌وجو: <?= h($q) ?> <a href="<?= BASE ?>/doctors?<?= qs(['specialty' => $specialty, 'city' => $city, 'sort' => $sort]) ?>" style="margin-right:4px;">✕</a></span>
      <?php endif; ?>
      <?php if ($specialty): ?>
        <span class="badge badge-blue"><?= h($specialty) ?> <a href="<?= BASE ?>/doctors?<?= qs(['q' => $q, 'city' => $city, 'sort' => $sort]) ?>" style="margin-right:4px;">✕</a></span>
      <?php endif; ?>
      <?php if ($city): ?>
        <span class="badge badge-blue"><?= h($city) ?> <a href="<?= BASE ?>/doctors?<?= qs(['q' => $q, 'specialty' => $specialty, 'sort' => $sort]) ?>" style="margin-right:4px;">✕</a></span>
      <?php endif; ?>
      <a href="<?= BASE ?>/doctors" style="font-size:13px;color:var(--text-muted);">پاک کردن همه</a>
    </div>
    <?php endif; ?>

    <p style="font-size:14px;color:var(--text-muted);margin-bottom:18px;">نمایش <strong><?= count($result) ?></strong> پزشک</p>

    <?php if (count($result) === 0): ?>
      <div style="text-align:center;padding:60px;color:var(--text-muted);">
        <div style="font-size:60px;margin-bottom:16px;">🔍</div>
        <h3>پزشکی با این مشخصات پیدا نشد</h3>
        <a href="<?= BASE ?>/doctors" class="btn btn-ghost" style="margin-top:16px;">نمایش همه پزشکان</a>
      </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:14px;">
      <?php foreach ($result as $d): ?>
      <div class="doctor-card-full">
        <div class="doc-avatar-lg <?= h($d['color']) ?>"><?= $d['avatar'] ?></div>
        <div class="doc-info">
          <h3><?= h($d['name']) ?></h3>
          <div class="specialty"><?= h($d['specialty']) ?></div>
          <div class="doc-city">📍 <?= h($d['city']) ?></div>
          <div class="rating-row">
            <span class="stars"><?= stars($d['rating']) ?></span>
            <span><?= $d['rating'] ?></span>
            <span style="color:var(--text-muted);font-size:12px;">| <?= $d['exp'] ?> سال تجربه</span>
            <?php if ($d['available']): ?>
              <span class="badge badge-green">نوبت دارد</span>
            <?php else: ?>
              <span class="badge badge-red">نوبت ندارد</span>
            <?php endif; ?>
          </div>
          <p style="font-size:13px;margin-top:6px;"><?= h($d['about']) ?></p>
        </div>
        <div class="doc-actions">
          <div class="fee"><?= fmtFee($d['fee']) ?> <small>تومان / ویزیت</small></div>
          <a href="<?= BASE ?>/doctors/<?= $d['id'] ?>" class="btn btn-primary btn-sm">مشاهده و رزرو</a>
          <a href="<?= BASE ?>/online-consult"          class="btn btn-ghost btn-sm">مشاوره آنلاین</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
