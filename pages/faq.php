<?php
$title       = 'سوالات متداول';
$description = 'پاسخ به سوالات متداول درباره نوبت‌گیری، مشاوره آنلاین، پرداخت و حساب کاربری در پزشکت.';

$q   = trim($_GET['q'] ?? '');
$cat = $_GET['cat'] ?? '';

$cats = [
    ['key' => 'نوبت',   'label' => '🗓 نوبت‌گیری'],
    ['key' => 'مشاوره', 'label' => '💬 مشاوره آنلاین'],
    ['key' => 'پرداخت', 'label' => '💳 پرداخت'],
    ['key' => 'حساب',   'label' => '👤 حساب کاربری'],
];

$allFaqs = [
    ['cat' => 'نوبت',   'q' => 'چطور نوبت آنلاین بگیرم؟',                     'a' => 'پزشک مورد نظر را پیدا کن، پروفایل او را باز کن و از بخش رزرو نوبت، تاریخ و ساعت را انتخاب کن.'],
    ['cat' => 'نوبت',   'q' => 'آیا می‌توانم نوبت را لغو کنم؟',               'a' => 'بله، تا ۲۴ ساعت قبل از زمان ملاقات می‌توانید نوبت را لغو کنید.'],
    ['cat' => 'نوبت',   'q' => 'اگر دکتر نوبت خالی نداشت چطور؟',              'a' => 'می‌توانید در لیست انتظار ثبت‌نام کنید. در صورت آزاد شدن نوبت، از طریق پیامک مطلع می‌شوید.'],
    ['cat' => 'مشاوره', 'q' => 'مشاوره آنلاین چطور انجام می‌شود؟',           'a' => 'پس از انتخاب نوع مشاوره و پرداخت، با پزشک ارتباط برقرار می‌شود.'],
    ['cat' => 'مشاوره', 'q' => 'مشاوره آنلاین معتبر و قانونی است؟',          'a' => 'بله. تمام پزشکان پزشکت دارای پروانه پزشکی معتبر از سازمان نظام پزشکی هستند.'],
    ['cat' => 'مشاوره', 'q' => 'آیا نسخه دیجیتال اعتبار دارد؟',              'a' => 'بله، نسخه‌های دیجیتال در داروخانه‌های طرف قرارداد معتبر هستند.'],
    ['cat' => 'پرداخت', 'q' => 'روش‌های پرداخت چیست؟',                       'a' => 'کارت‌های عضو شبکه شتاب، پرداخت اینترنتی، و در برخی موارد پرداخت در محل.'],
    ['cat' => 'پرداخت', 'q' => 'اگر از مشاوره راضی نبودم پول پس می‌گیرم؟',  'a' => 'بله، در صورت عدم رضایت در ۲۴ ساعت اول می‌توانید درخواست بازگشت وجه دهید.'],
    ['cat' => 'پرداخت', 'q' => 'آیا بیمه را قبول می‌کنید؟',                  'a' => 'برای بیمه تکمیلی در برخی پزشکان فاکتور رسمی صادر می‌شود.'],
    ['cat' => 'حساب',   'q' => 'چطور ثبت‌نام کنم؟',                           'a' => 'با شماره موبایل ثبت‌نام کنید. یک کد تأیید ارسال می‌شود.'],
    ['cat' => 'حساب',   'q' => 'اطلاعات پزشکی‌ام محرمانه است؟',               'a' => 'بله، طبق قوانین حفظ حریم خصوصی اطلاعات شما محرمانه نگهداری می‌شود.'],
    ['cat' => 'حساب',   'q' => 'رمز عبورم را فراموش کردم چطور؟',              'a' => 'از صفحه ورود، روی «فراموشی رمز عبور» کلیک کن.'],
];

$faqs = $allFaqs;
if ($cat) $faqs = array_filter($faqs, fn($f) => $f['cat'] === $cat);
if ($q)   $faqs = array_filter($faqs, fn($f) => mb_strpos($f['q'], $q) !== false || mb_strpos($f['a'], $q) !== false);
$faqs = array_values($faqs);

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>سوالات متداول</span></div>
    <h1>سوالات متداول</h1>
    <p>پاسخ سوالات رایج درباره پزشکت</p>
  </div>
</div>

<section class="section">
  <div class="section-inner" style="max-width:780px;">
    <form action="<?= BASE ?>/faq" method="GET" class="search-box" style="margin-bottom:32px;">
      <span style="font-size:18px;padding:6px;color:var(--text-muted);">🔍</span>
      <input type="text" name="q" value="<?= h($q) ?>" placeholder="جست‌وجو در سوالات…"
             style="flex:1;border:none;outline:none;font-family:inherit;font-size:14px;background:transparent;">
      <button type="submit" class="btn btn-primary btn-sm">جست‌وجو</button>
    </form>

    <div class="faq-cats" style="margin-bottom:24px;">
      <a href="<?= BASE ?>/faq" class="faq-cat-btn <?= !$cat ? 'active' : '' ?>">همه</a>
      <?php foreach ($cats as $c): ?>
      <a href="<?= BASE ?>/faq?cat=<?= urlencode($c['key']) ?>"
         class="faq-cat-btn <?= $cat === $c['key'] ? 'active' : '' ?>"><?= h($c['label']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (count($faqs) === 0): ?>
      <p style="text-align:center;color:var(--text-muted);padding:30px;">❌ نتیجه‌ای پیدا نشد</p>
    <?php else: ?>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
      <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
        <div class="faq-q" onclick="this.closest('.faq-item').classList.toggle('open')">
          <?= h($f['q']) ?> <span class="arrow">⌄</span>
        </div>
        <div class="faq-a"><?= h($f['a']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="margin-top:40px;background:var(--bg);border-radius:16px;padding:28px;text-align:center;">
      <h3 style="margin-bottom:8px;">جواب سوالت رو پیدا نکردی؟</h3>
      <p style="font-size:14px;margin-bottom:20px;">تیم پشتیبانی ما آماده کمک است.</p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="<?= BASE ?>/contact" class="btn btn-primary">تماس با ما</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
