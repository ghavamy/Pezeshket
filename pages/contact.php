<?php
$title       = 'تماس با ما';
$description = 'تماس با پشتیبانی پزشکت از طریق تلفن، ایمیل، تلگرام یا فرم تماس.';

$subjects = ['سوال عمومی', 'مشکل فنی', 'همکاری پزشک', 'گزارش مشکل', 'پیشنهاد و انتقاد'];
$contactInfo = [
    ['icon' => '📞', 'label' => 'تلفن پشتیبانی', 'value' => '۰۲۱-۸۸۰۰۰۰۰۰<br>شنبه تا پنج‌شنبه، ۹ تا ۲۱'],
    ['icon' => '📧', 'label' => 'ایمیل',          'value' => 'info@pezeshket.com'],
    ['icon' => '📍', 'label' => 'آدرس',           'value' => 'تهران، خیابان ولیعصر، بالاتر از میدان ونک'],
    ['icon' => '✈️', 'label' => 'تلگرام',         'value' => '@pezeshket_support'],
];

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    if (!$firstName || !$email || !$message) {
        $error = 'همه فیلدهای اجباری را پر کنید.';
    } else {
        // In production: save to DB or send email
        $success = true;
    }
}

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>تماس با ما</span></div>
    <h1>تماس با ما</h1>
    <p>هر سوالی داری، اینجاییم</p>
  </div>
</div>

<section class="section">
  <div class="section-inner">
    <div class="contact-grid">
      <div class="contact-form-box">
        <h2 style="margin-bottom:6px;">پیام بفرست</h2>
        <p style="font-size:14px;margin-bottom:28px;">در اسرع وقت پاسخت رو می‌دیم.</p>

        <?php if ($success): ?>
        <div style="background:#e4f7ef;border:1px solid #22b6a5;border-radius:12px;padding:16px;margin-bottom:20px;color:#1a7a5e;">✓ پیام شما دریافت شد. به زودی پاسخ می‌دهیم.</div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div style="background:#fdeaea;border:1px solid #d93a3a;border-radius:12px;padding:16px;margin-bottom:20px;color:#d93a3a;">⚠️ <?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE ?>/contact">
          <div class="form-row">
            <div class="form-group"><label>نام</label><input type="text" name="firstName" placeholder="نام شما" required value="<?= h($_POST['firstName'] ?? '') ?>"></div>
            <div class="form-group"><label>نام خانوادگی</label><input type="text" name="lastName" placeholder="نام خانوادگی" value="<?= h($_POST['lastName'] ?? '') ?>"></div>
          </div>
          <div class="form-group"><label>ایمیل</label><input type="email" name="email" placeholder="example@email.com" required value="<?= h($_POST['email'] ?? '') ?>"></div>
          <div class="form-group"><label>شماره تماس</label><input type="tel" name="phone" placeholder="۰۹۱۲۰۰۰۰۰۰۰" value="<?= h($_POST['phone'] ?? '') ?>"></div>
          <div class="form-group">
            <label>موضوع</label>
            <select name="subject">
              <?php foreach ($subjects as $s): ?>
              <option><?= h($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>پیام</label><textarea name="message" rows="5" placeholder="پیامت را اینجا بنویس…" required><?= h($_POST['message'] ?? '') ?></textarea></div>
          <button type="submit" class="btn btn-primary btn-block btn-lg">ارسال پیام</button>
        </form>
      </div>

      <div>
        <div class="contact-info-box" style="margin-bottom:20px;">
          <h3 style="margin-bottom:20px;">راه‌های ارتباطی</h3>
          <?php foreach ($contactInfo as $ci): ?>
          <div class="contact-info-item">
            <div class="contact-info-icon"><?= $ci['icon'] ?></div>
            <div><strong><?= h($ci['label']) ?></strong><span><?= $ci['value'] ?></span></div>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="background:linear-gradient(135deg,var(--primary-dark),#1a9e8e);border-radius:16px;padding:24px;color:#fff;text-align:center;">
          <div style="font-size:40px;margin-bottom:10px;">💬</div>
          <h3 style="margin-bottom:8px;">چت آنلاین</h3>
          <p style="opacity:.9;font-size:14px;margin-bottom:16px;">اکنون آنلاین هستیم.</p>
          <button class="btn btn-block" style="background:rgba(92,85,85,.6);color:#fff;border:1.5px solid rgba(255,255,255,.6);" onclick="showToast('چت در حال بارگذاری است…')">شروع چت</button>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
