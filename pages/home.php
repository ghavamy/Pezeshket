<?php
$title       = 'پزشکت | پلتفرم جامع سلامت آنلاین';
$description = 'پزشک متخصص پیدا کن، نوبت آنلاین بگیر و مشاوره داشته باش.';

$popularSearches = ['قلب', 'پوست', 'روان‌شناسی', 'دندان'];
$allSpecialties  = getSpecialties();
$featuredDoctors = array_slice(array_filter(getDoctors(), fn($d) => $d['available']), 0, 6);
$latestArticles  = array_slice(getArticles(), 0, 6);

$consultTypes = [
    ['icon' => '📱', 'name' => 'مشاوره متنی',    'sub' => 'پاسخ در کمتر از ۱ ساعت'],
    ['icon' => '📞', 'name' => 'مشاوره تلفنی',   'sub' => 'صحبت مستقیم با پزشک'],
    ['icon' => '🎥', 'name' => 'مشاوره تصویری',  'sub' => 'ویزیت آنلاین کامل'],
    ['icon' => '⚡', 'name' => 'اورژانس آنلاین', 'sub' => 'مشاوره فوری ۲۴/۷'],
];
$trustItems = [
    ['icon' => '🏅', 'title' => 'پزشکان تأیید‌شده',   'sub' => 'مدارک و پروانه معتبر'],
    ['icon' => '🔒', 'title' => 'اطلاعات محرمانه',     'sub' => 'حریم خصوصی کامل'],
    ['icon' => '⚡', 'title' => 'نوبت فوری',            'sub' => 'رزرو در کمتر از ۲ دقیقه'],
    ['icon' => '💬', 'title' => 'مشاوره آنلاین',        'sub' => 'ویدیو، تلفن و متن'],
    ['icon' => '⭐', 'title' => 'نظرات واقعی',          'sub' => 'تجربه بیماران'],
];
$testimonials = [
    ['name' => 'فاطمه رضایی', 'city' => 'تهران',  'avatar' => '👩', 'bg' => '#e4f7ef',
     'text' => 'در کمتر از ۵ دقیقه نوبت گرفتم و پزشک دقیقاً همان چیزی بود که دنبالش بودم.'],
    ['name' => 'علی محمدی',   'city' => 'مشهد',   'avatar' => '👨', 'bg' => '#ddeaff',
     'text' => 'مشاوره آنلاین پزشکت واقعاً راحت بود. بدون صف و انتظار مشکلم رو حل کردم.'],
    ['name' => 'مریم کریمی',  'city' => 'اصفهان', 'avatar' => '👩', 'bg' => '#ffedf4',
     'text' => 'نظرات بیماران قبلی کمک زیادی در انتخاب پزشک کرد. ممنون پزشکت!'],
];

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero">
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-badge">🩺 مراقبت هوشمندانه از سلامتی</div>
      <h1>پزشک مناسب خودت را<br><b>آنلاین پیدا کن</b></h1>
      <p class="hero-desc">از میان هزاران پزشک متخصص، بهترین را انتخاب کن، نوبت آنلاین بگیر و با خیال راحت مراقب سلامتت باش.</p>

      <form class="search-box" action="<?= BASE ?>/doctors" method="GET">
        <button type="button" style="background:none;border:none;font-size:18px;padding:6px;color:var(--text-muted);">🔍</button>
        <input type="text" name="q" placeholder="نام پزشک، تخصص یا بیماری را بنویس…" autocomplete="off">
        <button type="submit" class="btn btn-primary">جست‌وجو</button>
      </form>

      <div class="hero-tags">
        <span>جست‌وجوهای محبوب:</span>
        <?php foreach ($popularSearches as $s): ?>
          <a href="<?= BASE ?>/doctors?specialty=<?= urlencode($s) ?>"><?= h($s) ?></a>
        <?php endforeach; ?>
        <a href="<?= BASE ?>/online-consult">مشاوره آنلاین</a>
      </div>

      <div class="hero-shortcuts">
        <a href="<?= BASE ?>/doctors"        class="hero-shortcut"><span class="sh-icon">🩺</span><span>نوبت آنلاین</span></a>
        <a href="<?= BASE ?>/online-consult" class="hero-shortcut"><span class="sh-icon">💬</span><span>مشاوره فوری</span></a>
        <a href="<?= BASE ?>/specialties"    class="hero-shortcut"><span class="sh-icon">📋</span><span>تخصص‌ها</span></a>
        <a href="<?= BASE ?>/online-consult" class="hero-shortcut urgent"><span class="sh-icon">🚨</span><span>اورژانس</span></a>
      </div>

      <div class="hero-stats">
        <div class="hero-stat"><strong>+۵۰۰۰</strong><span>پزشک متخصص</span></div>
        <div class="hero-stat"><strong>+۱۲۰,۰۰۰</strong><span>نوبت ثبت‌شده</span></div>
        <div class="hero-stat"><strong>+۳۰</strong><span>تخصص پزشکی</span></div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-orb"></div>
      <div class="hero-emoji">🩺</div>
      <div class="float-card one"><div class="dot"></div> نوبت آنلاین</div>
      <div class="float-card two"><div class="dot yellow"></div> مشاوره فوری ۲۴/۷</div>
      <div class="float-card three">✓ تأییدشده</div>
    </div>
  </div>
</section>

<div class="trust-strip">
  <div class="trust-strip-inner">
    <?php foreach ($trustItems as $t): ?>
    <div class="trust-item">
      <span class="trust-icon"><?= $t['icon'] ?></span>
      <div><strong><?= h($t['title']) ?></strong><span><?= h($t['sub']) ?></span></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<section class="section">
  <div class="section-inner">
    <div class="section-head">
      <div><span class="overline">دسترسی سریع</span><h2>دنبال چه تخصصی هستی؟</h2></div>
      <a href="<?= BASE ?>/specialties" class="see-all">همه تخصص‌ها ←</a>
    </div>
    <div class="spec-grid">
      <?php foreach (array_slice($allSpecialties, 0, 12) as $s): ?>
      <a href="<?= BASE ?>/doctors?specialty=<?= urlencode($s['name']) ?>" class="spec-card">
        <div class="spec-icon"><?= $s['icon'] ?></div>
        <div><?= h($s['name']) ?></div>
        <div class="spec-count"><?= $s['count'] ?> پزشک</div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section tint">
  <div class="section-inner">
    <div class="section-head">
      <div><span class="overline">پیشنهادهای ما</span><h2>پزشکان منتخب</h2></div>
      <div style="display:flex;align-items:center;gap:12px;">
        <div class="carousel-arrows">
          <button onclick="scrollCarousel('docCarousel',-1)">‹</button>
          <button onclick="scrollCarousel('docCarousel',1)">›</button>
        </div>
        <a href="<?= BASE ?>/doctors" class="see-all">همه پزشکان ←</a>
      </div>
    </div>
    <div class="carousel" id="docCarousel">
      <?php foreach ($featuredDoctors as $d): ?>
      <div class="doc-card">
        <div class="doc-avatar <?= h($d['color']) ?>"><?= $d['avatar'] ?></div>
        <h3><?= h($d['name']) ?></h3>
        <div class="specialty"><?= h($d['specialty']) ?></div>
        <div class="doc-rating">
          <?= stars($d['rating']) ?> <?= $d['rating'] ?> <span>| <?= $d['exp'] ?> سال سابقه</span>
        </div>
        <div class="doc-card-meta">
          <small>📍 <?= h($d['city']) ?></small>
          <small>💰 <?= fmtFee($d['fee']) ?> تومان</small>
        </div>
        <a href="<?= BASE ?>/doctors/<?= $d['id'] ?>" class="btn btn-primary btn-block btn-sm">مشاهده پروفایل</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-inner">
    <div class="consult-promo-box">
      <div class="consult-promo-text">
        <div class="tag" style="background:rgba(255,255,255,.18);color:#fff;margin-bottom:16px;">جدید 🔥</div>
        <h2 style="color:#fff;font-size:28px;margin-bottom:12px;">مشاوره پزشکی آنلاین<br>هر کجا که هستی</h2>
        <p style="color:rgba(255,255,255,.88);margin-bottom:22px;">بدون نیاز به حضور، از خانه با پزشک متخصص ارتباط بگیر.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <a href="<?= BASE ?>/online-consult" class="btn btn-outline btn-lg">شروع مشاوره</a>
          <a href="<?= BASE ?>/online-consult" class="btn btn-lg" style="background:rgba(255,255,255,.18);color:#fff;">بیشتر بدان ←</a>
        </div>
      </div>
      <div class="consult-promo-cards">
        <?php foreach ($consultTypes as $ct): ?>
        <div class="consult-promo-card">
          <div style="font-size:34px;margin-bottom:8px;"><?= $ct['icon'] ?></div>
          <strong style="display:block;margin-bottom:4px;"><?= h($ct['name']) ?></strong>
          <span style="font-size:12px;opacity:.82;"><?= h($ct['sub']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section tint">
  <div class="section-inner">
    <div class="section-head">
      <div><span class="overline">مطالب کاربردی</span><h2>تازه‌های مجله سلامت</h2></div>
      <div style="display:flex;align-items:center;gap:12px;">
        <div class="carousel-arrows">
          <button onclick="scrollCarousel('artCarousel',-1)">‹</button>
          <button onclick="scrollCarousel('artCarousel',1)">›</button>
        </div>
        <a href="<?= BASE ?>/articles" class="see-all">آرشیو مطالب ←</a>
      </div>
    </div>
    <div class="carousel" id="artCarousel">
      <?php foreach ($latestArticles as $a): ?>
      <div class="article-card">
        <div class="article-cover <?= h($a['color']) ?>"><?= $a['icon'] ?></div>
        <div class="article-body">
          <div class="article-cat"><?= h($a['cat']) ?></div>
          <h3><?= h($a['title']) ?></h3>
          <p><?= h($a['summary']) ?></p>
          <div class="article-footer">
            <a href="<?= BASE ?>/articles/<?= $a['id'] ?>" class="read-more">ادامه مطلب ←</a>
            <time><?= h($a['date']) ?></time>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-inner">
    <div class="section-head">
      <div><span class="overline">تجربه کاربران</span><h2>اونا چی گفتن؟</h2></div>
    </div>
    <div class="testimonials-grid">
      <?php foreach ($testimonials as $t): ?>
      <div style="background:var(--surface);border:1.5px solid var(--border);border-radius:16px;padding:22px;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
          <div style="width:44px;height:44px;border-radius:50%;background:<?= h($t['bg']) ?>;display:flex;align-items:center;justify-content:center;font-size:22px;"><?= $t['avatar'] ?></div>
          <div><strong style="display:block;font-size:15px;"><?= h($t['name']) ?></strong><span style="font-size:12px;color:var(--text-muted);"><?= h($t['city']) ?></span></div>
          <div style="margin-right:auto;color:#e5a52b;font-size:14px;">★★★★★</div>
        </div>
        <p style="font-size:14px;line-height:1.9;">"<?= h($t['text']) ?>"</p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div style="padding:0 5% 56px;max-width:1320px;margin:0 auto;">
  <div class="cta-banner">
    <div>
      <h2>از آگاهی تا مراقبت؛ یک قدم نزدیک‌تر</h2>
      <p>اطلاعات سلامت را بخوان، پزشک مناسب را پیدا کن و انتخاب آگاهانه‌تری داشته باش.</p>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
      <a href="<?= BASE ?>/doctors"  class="btn btn-lg" style="background:#fff;color:var(--primary-dark);">پیدا کردن پزشک</a>
      <a href="<?= BASE ?>/articles" class="btn btn-outline btn-lg">مطالعه مجله</a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
