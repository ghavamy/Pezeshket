<?php
$title       = 'مشاوره آنلاین';
$description = 'مشاوره آنلاین با پزشکان متخصص از طریق متن، تلفن و ویدیو. ۲۴/۷ در دسترس، حریم خصوصی کامل، پاسخ در کمتر از ۱ ساعت.';

$heroStats = [
    ['value' => '۲۴/۷',   'label' => 'در دسترس'],
    ['value' => '+۱۰۰۰',  'label' => 'پزشک آنلاین'],
    ['value' => '۱ ساعت', 'label' => 'زمان پاسخ'],
    ['value' => '۱۰۰٪',   'label' => 'محرمانه'],
];
$steps = [
    ['num' => '۱', 'icon' => '🩺', 'title' => 'انتخاب پزشک',   'desc' => 'از میان پزشکان آنلاین بر اساس تخصص و امتیاز انتخاب کن.'],
    ['num' => '۲', 'icon' => '💳', 'title' => 'پرداخت آنلاین',  'desc' => 'هزینه مشاوره را به صورت امن آنلاین پرداخت کن.'],
    ['num' => '۳', 'icon' => '💬', 'title' => 'شروع مشاوره',    'desc' => 'از طریق متن، تلفن یا ویدیو با پزشک ارتباط بگیر.'],
    ['num' => '۴', 'icon' => '📋', 'title' => 'دریافت نسخه',    'desc' => 'نسخه دیجیتال و راهنمای درمانی را دریافت کن.'],
];
$consultTypes = [
    ['icon' => '📱', 'name' => 'مشاوره متنی',  'desc' => 'سوالت را بنویس و در کمتر از ۱ ساعت پاسخ بگیر.',   'price' => 'از ۵۰,۰۰۰ تومان'],
    ['icon' => '📞', 'name' => 'مشاوره تلفنی', 'desc' => 'مستقیم با پزشک صحبت کن. ۱۵ تا ۳۰ دقیقه.',          'price' => 'از ۱۵۰,۰۰۰ تومان'],
    ['icon' => '🎥', 'name' => 'ویزیت تصویری','desc' => 'ویزیت آنلاین کامل با تصویر زنده. ۳۰ دقیقه.',          'price' => 'از ۲۵۰,۰۰۰ تومان'],
];

$allDoctors    = getDoctors();
$onlineDoctors = [
    array_merge($allDoctors[2], ['online' => true,  'waitMin' => null]),
    array_merge($allDoctors[1], ['online' => true,  'waitMin' => null]),
    array_merge($allDoctors[0], ['online' => false, 'waitMin' => 20]),
];

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section style="background:linear-gradient(130deg,#1e3a8a,#2368e8,#3576e8);padding:70px 0;color:#fff;">
  <div class="section-inner" style="text-align:center;">
    <span style="display:inline-block;background:rgba(255,255,255,.15);color:#fff;font-size:13px;font-weight:600;padding:7px 16px;border-radius:30px;margin-bottom:18px;">🔥 محبوب‌ترین سرویس</span>
    <h1 style="color:#fff;font-size:42px;margin-bottom:16px;">مشاوره پزشکی آنلاین<br>هر کجا، هر زمان</h1>
    <p style="color:rgba(255,255,255,.88);font-size:16px;max-width:520px;margin:0 auto 32px;">بدون نیاز به مراجعه حضوری، از خانه با پزشک متخصص ارتباط بگیر.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="#types" class="btn btn-lg" style="background:#fff;color:var(--blue);">شروع مشاوره</a>
      <a href="#how"   class="btn btn-outline btn-lg">چطور کار می‌کنه؟</a>
    </div>
    <div class="consult-hero-stats">
      <?php foreach ($heroStats as $s): ?>
      <div style="text-align:center;"><strong style="font-size:26px;display:block;"><?= h($s['value']) ?></strong><span style="opacity:.8;font-size:13px;"><?= h($s['label']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="how">
  <div class="section-inner">
    <div class="section-head" style="display:block;text-align:center;margin-bottom:40px;">
      <span class="overline">نحوه استفاده</span><h2>در ۳ مرحله ساده</h2>
    </div>
    <div class="consult-steps">
      <?php foreach ($steps as $s): ?>
      <div class="consult-step">
        <div class="step-num"><?= h($s['num']) ?></div>
        <div style="font-size:36px;margin-bottom:12px;"><?= $s['icon'] ?></div>
        <h3 style="margin-bottom:8px;"><?= h($s['title']) ?></h3>
        <p style="font-size:13px;"><?= h($s['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section tint" id="types">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:36px;"><span class="overline">انواع مشاوره</span><h2>روش مشاوره را انتخاب کن</h2></div>
    <div class="consult-types">
      <?php foreach ($consultTypes as $i => $t): ?>
      <div class="consult-type <?= $i === 0 ? 'active' : '' ?>" onclick="selectType(this)">
        <div class="type-icon"><?= $t['icon'] ?></div>
        <h3><?= h($t['name']) ?></h3>
        <p><?= h($t['desc']) ?></p>
        <div class="consult-price"><?= h($t['price']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-inner">
    <div class="section-head">
      <div><span class="overline">آنلاین الان</span><h2>پزشکان آماده مشاوره</h2></div>
      <a href="<?= BASE ?>/doctors" class="see-all">همه پزشکان ←</a>
    </div>
    <div class="online-docs-grid">
      <?php foreach ($onlineDoctors as $d): ?>
      <div style="background:#fff;border:1.5px solid <?= $d['online'] ? '#22b6a5' : 'var(--border)' ?>;border-radius:16px;padding:22px;display:flex;gap:14px;align-items:center;">
        <div class="doc-avatar-lg <?= h($d['color']) ?>"><?= $d['avatar'] ?></div>
        <div style="flex:1;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
            <h3 style="font-size:15px;"><?= h($d['name']) ?></h3>
            <?php if ($d['online']): ?>
              <span class="badge badge-green">آنلاین</span>
            <?php else: ?>
              <span class="badge badge-orange">در <?= $d['waitMin'] ?> دقیقه</span>
            <?php endif; ?>
          </div>
          <div style="font-size:13px;color:var(--text-sub);margin-bottom:8px;"><?= h($d['specialty']) ?></div>
          <div style="font-size:12px;color:#e5a52b;margin-bottom:10px;"><?= stars($d['rating']) ?> <?= $d['rating'] ?></div>
          <a href="<?= $d['online'] ? BASE . '/online-consult#types' : '#' ?>"
             class="btn <?= $d['online'] ? 'btn-teal' : 'btn-ghost' ?> btn-sm btn-block">
            <?= $d['online'] ? 'مشاوره آنلاین' : 'اطلاع‌رسانی' ?>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
function selectType(el) {
    document.querySelectorAll('.consult-type').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
