<?php
$title       = 'درباره ما';
$description = 'درباره پزشکت: پلتفرم جامع سلامت آنلاین که در سال ۱۴۰۰ تأسیس شد.';

$mission = 'پزشکت در سال ۱۴۰۰ با هدف ساده کردن دسترسی به خدمات پزشکی در ایران راه‌اندازی شد. ما معتقدیم هر کسی باید بتواند به راحتی به یک پزشک متخصص دسترسی داشته باشد.';
$missionCards = [
    ['icon' => '🏥', 'label' => 'مراقبت حرفه‌ای',      'bg1' => '#e8f0fd', 'bg2' => '#ddeaff'],
    ['icon' => '🔒', 'label' => 'امنیت و حریم خصوصی',  'bg1' => '#e4f7ef', 'bg2' => '#d4f0e6'],
    ['icon' => '💙', 'label' => 'مراقبت از بیمار',      'bg1' => '#fff0e4', 'bg2' => '#ffe6d0'],
    ['icon' => '⚡', 'label' => 'دسترسی سریع',          'bg1' => '#f0eaff', 'bg2' => '#e8e0ff'],
];
$stats = [
    ['value' => '+۵۰۰۰',    'label' => 'پزشک متخصص',          'color' => '#2368e8'],
    ['value' => '+۱۲۰,۰۰۰', 'label' => 'نوبت ثبت‌شده',        'color' => '#1a52c2'],
    ['value' => '+۳۰',      'label' => 'تخصص پزشکی',           'color' => '#1a9e8e'],
    ['value' => '۴.۸',      'label' => 'امتیاز رضایت کاربران', 'color' => '#7c3aed'],
];
$values = [
    ['icon' => '🎯', 'title' => 'دقت و کیفیت',    'desc' => 'همه پزشکان ما مدارک معتبر دارند و فرآیند تأیید دقیقی طی کرده‌اند.'],
    ['icon' => '🤝', 'title' => 'اعتماد',          'desc' => 'شفافیت در قیمت‌گذاری، نظرات واقعی و اطلاعات کامل پزشکان.'],
    ['icon' => '♿', 'title' => 'دسترسی همگانی',  'desc' => 'هدف ما دسترسی آسان به خدمات پزشکی برای همه ایرانیان است.'],
    ['icon' => '🔐', 'title' => 'حریم خصوصی',     'desc' => 'اطلاعات پزشکی شما کاملاً محرمانه و ایمن نگهداری می‌شود.'],
];
$team = [
    ['avatar' => '👨‍💼', 'name' => 'علی رضایی',        'role' => 'مدیرعامل و بنیان‌گذار'],
    ['avatar' => '👩‍⚕️', 'name' => 'دکتر مریم احمدی',  'role' => 'مدیر پزشکی'],
    ['avatar' => '👨‍💻', 'name' => 'سامان کریمی',       'role' => 'مدیر فنی'],
    ['avatar' => '👩‍🎨', 'name' => 'نیلوفر حسینی',      'role' => 'مدیر تجربه کاربری'],
];

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero about-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>درباره ما</span></div>
    <h1>درباره پزشکت</h1>
    <p>پلتفرم جامع سلامت آنلاین، ساخته‌شده برای مراقبت بهتر</p>
  </div>
</div>

<section class="section">
  <div class="section-inner">
    <div class="about-mission-grid">
      <div>
        <span class="overline">ماموریت ما</span>
        <h2 style="margin:8px 0 16px;">سلامت برای همه، نه فقط برخی</h2>
        <p style="font-size:15px;line-height:2.1;"><?= h($mission) ?></p>
        <div style="display:flex;gap:14px;margin-top:24px;">
          <a href="<?= BASE ?>/doctors"        class="btn btn-primary">پیدا کردن پزشک</a>
          <a href="<?= BASE ?>/online-consult" class="btn btn-ghost">مشاوره آنلاین</a>
        </div>
      </div>
      <div class="about-icon-grid">
        <?php foreach ($missionCards as $c): ?>
        <div style="background:linear-gradient(135deg,<?= h($c['bg1']) ?>,<?= h($c['bg2']) ?>);border-radius:18px;padding:30px;text-align:center;">
          <div style="font-size:40px;margin-bottom:10px;"><?= $c['icon'] ?></div>
          <strong style="font-size:15px;display:block;"><?= h($c['label']) ?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section tint">
  <div class="section-inner">
    <div class="stat-row">
      <?php foreach ($stats as $s): ?>
      <div class="stat-box" style="background:<?= h($s['color']) ?>;"><strong><?= h($s['value']) ?></strong><span><?= h($s['label']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:36px;"><span class="overline">ارزش‌های ما</span><h2>چیزی که برامون مهمه</h2></div>
    <div class="values-grid">
      <?php foreach ($values as $v): ?>
      <div class="value-card">
        <div class="value-icon"><?= $v['icon'] ?></div>
        <h3 style="margin-bottom:8px;"><?= h($v['title']) ?></h3>
        <p style="font-size:13px;"><?= h($v['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section tint">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:36px;"><span class="overline">تیم ما</span><h2>افرادی که پزشکت را می‌سازند</h2></div>
    <div class="team-grid">
      <?php foreach ($team as $m): ?>
      <div class="team-card">
        <div class="team-avatar"><?= $m['avatar'] ?></div>
        <h3><?= h($m['name']) ?></h3>
        <div class="role"><?= h($m['role']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
