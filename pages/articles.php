<?php
$title       = 'مجله سلامت';
$description = 'مقالات پزشکی معتبر و جدید در زمینه تغذیه، سلامت روان، سبک زندگی و بیماری‌های شایع.';

$currentCat = $_GET['cat'] ?? '';

$categories = [
    ['name' => 'تغذیه',      'icon' => '🍎'],
    ['name' => 'سلامت روان', 'icon' => '🧘'],
    ['name' => 'سبک زندگی', 'icon' => '💤'],
    ['name' => 'تحرک',       'icon' => '🚶'],
    ['name' => 'قلب',        'icon' => '❤️'],
    ['name' => 'پوست',       'icon' => '🌿'],
];

$allArticles = getArticles();
$articles    = $currentCat ? array_filter($allArticles, fn($a) => $a['cat'] === $currentCat) : $allArticles;
$popular     = array_slice($allArticles, 0, 4);

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-inner">
    <div class="breadcrumb"><a href="<?= BASE ?>/">خانه</a><span>/</span><span>مجله سلامت</span></div>
    <h1>مجله سلامت پزشکت</h1>
    <p>مطالب علمی و کاربردی درباره سلامت، تغذیه و سبک زندگی</p>
  </div>
</div>

<div class="section">
  <div class="section-inner">
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:30px;">
      <a href="<?= BASE ?>/articles" class="faq-cat-btn <?= !$currentCat ? 'active' : '' ?>">همه مطالب</a>
      <?php foreach ($categories as $cat): ?>
      <a href="<?= BASE ?>/articles?cat=<?= urlencode($cat['name']) ?>"
         class="faq-cat-btn <?= $currentCat === $cat['name'] ? 'active' : '' ?>">
        <?= $cat['icon'] ?> <?= h($cat['name']) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="articles-layout">
      <div>
        <div class="articles-main-grid">
          <?php foreach ($articles as $a): ?>
          <div class="article-card">
            <div class="article-cover <?= h($a['color']) ?>"><?= $a['icon'] ?></div>
            <div class="article-body">
              <div class="article-cat"><?= h($a['cat']) ?></div>
              <h3><?= h($a['title']) ?></h3>
              <p><?= h($a['summary']) ?></p>
              <div class="article-footer">
                <a href="<?= BASE ?>/articles/<?= $a['id'] ?>" class="read-more">ادامه مطلب ←</a>
                <time><?= h($a['date']) ?> | <?= h($a['readtime']) ?></time>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($articles) === 0): ?>
          <p style="text-align:center;padding:40px;color:var(--text-muted);">مطلبی در این دسته‌بندی پیدا نشد</p>
        <?php endif; ?>
      </div>

      <aside>
        <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:20px;">
          <h4 style="margin-bottom:16px;">پربازدیدترین</h4>
          <div class="articles-sidebar">
            <?php foreach ($popular as $a): ?>
            <a href="<?= BASE ?>/articles/<?= $a['id'] ?>" class="article-small">
              <div class="article-small-thumb <?= h($a['color']) ?>"><?= $a['icon'] ?></div>
              <div class="article-small-body">
                <h4><?= h($a['title']) ?></h4>
                <span><?= h($a['date']) ?> | <?= h($a['readtime']) ?></span>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:20px;">
          <h4 style="margin-bottom:14px;">دسته‌بندی‌ها</h4>
          <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE ?>/articles?cat=<?= urlencode($cat['name']) ?>" class="badge badge-blue" style="cursor:pointer;padding:6px 14px;">
              <?= h($cat['name']) ?>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div style="background:linear-gradient(135deg,var(--blue),#4388f7);border-radius:14px;padding:24px;color:#fff;text-align:center;">
          <div style="font-size:36px;margin-bottom:10px;">📩</div>
          <h4 style="color:#fff;margin-bottom:8px;">خبرنامه سلامت</h4>
          <p style="font-size:13px;opacity:.88;margin-bottom:16px;">آخرین مطالب را در ایمیلت دریافت کن.</p>
          <form action="<?= BASE ?>/api/newsletter" method="POST">
            <input type="email" name="email" placeholder="ایمیل شما" style="width:100%;font-family:inherit;padding:10px;border-radius:9px;border:none;outline:none;font-size:13px;margin-bottom:10px;">
            <button class="btn btn-block" type="submit" style="background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.4);">عضویت</button>
          </form>
        </div>
      </aside>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
