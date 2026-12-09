<?php
// Strip BASE from the current path so navActive compares bare paths
$_rawPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$_rawPath = rtrim($_rawPath, '/') ?: '/';
$cp = BASE === '' ? $_rawPath : preg_replace('#^' . preg_quote(BASE, '#') . '#', '', $_rawPath);
$cp = rtrim($cp, '/') ?: '/';

function navActive(string $path, string $cp): string {
    if ($path === '/') return $cp === '/' ? 'active' : '';
    return strpos($cp, $path) === 0 ? 'active' : '';
}
?>
<header class="header">
  <div class="header-inner">
    <a class="logo" href="<?= BASE ?>/" aria-label="پزشکت، صفحه اصلی"><img src="<?= BASE ?>/images/لوگوی شرکت.png" alt="لوگوی پزشکت"></a>

    <nav class="nav">
      <a href="<?= BASE ?>/"               class="<?= navActive('/', $cp) ?>">خانه</a>
      <a href="<?= BASE ?>/doctors"        class="<?= navActive('/doctors', $cp) ?>">پزشکان</a>
      <a href="<?= BASE ?>/specialties"    class="<?= navActive('/specialties', $cp) ?>">تخصص‌ها</a>
      <a href="<?= BASE ?>/online-consult" class="<?= navActive('/online-consult', $cp) ?>">مشاوره آنلاین</a>
      <a href="<?= BASE ?>/articles"       class="<?= navActive('/articles', $cp) ?>">مجله سلامت</a>
      <a href="<?= BASE ?>/about"          class="<?= navActive('/about', $cp) ?>">درباره ما</a>
    </nav>

    <div class="header-actions">
      <a href="<?= BASE ?>/login"    class="btn btn-ghost btn-sm">ورود</a>
      <a href="<?= BASE ?>/register" class="btn btn-primary btn-sm">ثبت‌نام</a>
      <div class="hamburger" id="hamburger" aria-label="منو" role="button" onclick="toggleMobileNav()">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
</header>

<!-- ── Mobile nav drawer ──────────────────────────────────── -->
<div class="mobile-nav" id="mobileNav" onclick="closeMobileNavOutside(event)">
  <div class="mobile-nav-panel">
    <div class="mobile-nav-header">
      <a class="logo" href="<?= BASE ?>/" aria-label="پزشکت، صفحه اصلی"><img src="<?= BASE ?>/images/لوگوی شرکت.png" alt="لوگوی پزشکت"></a>
      <button class="mobile-nav-close" onclick="toggleMobileNav()" aria-label="بستن منو">✕</button>
    </div>
    <div class="mobile-nav-links">
      <a href="<?= BASE ?>/"               class="<?= navActive('/', $cp) ?>"><span class="nav-icon">🏠</span>خانه</a>
      <a href="<?= BASE ?>/doctors"        class="<?= navActive('/doctors', $cp) ?>"><span class="nav-icon">🩺</span>پزشکان</a>
      <a href="<?= BASE ?>/specialties"    class="<?= navActive('/specialties', $cp) ?>"><span class="nav-icon">📋</span>تخصص‌ها</a>
      <a href="<?= BASE ?>/online-consult" class="<?= navActive('/online-consult', $cp) ?>"><span class="nav-icon">💬</span>مشاوره آنلاین</a>
      <a href="<?= BASE ?>/articles"       class="<?= navActive('/articles', $cp) ?>"><span class="nav-icon">📰</span>مجله سلامت</a>
      <hr class="mobile-nav-divider">
      <a href="<?= BASE ?>/about"          class="<?= navActive('/about', $cp) ?>"><span class="nav-icon">ℹ️</span>درباره ما</a>
      <a href="<?= BASE ?>/contact"        class="<?= navActive('/contact', $cp) ?>"><span class="nav-icon">📞</span>تماس با ما</a>
      <a href="<?= BASE ?>/faq"            class="<?= navActive('/faq', $cp) ?>"><span class="nav-icon">❓</span>سوالات متداول</a>
    </div>
    <div class="mobile-nav-footer">
      <a href="<?= BASE ?>/login"    class="btn btn-ghost btn-block">ورود</a>
      <a href="<?= BASE ?>/register" class="btn btn-primary btn-block">ثبت‌نام رایگان</a>
    </div>
  </div>
</div>

<!-- ── Bottom nav (mobile) ───────────────────────────────── -->
<nav class="bottom-nav" aria-label="ناوبری اصلی">
  <div class="bottom-nav-items">
    <a href="<?= BASE ?>/"               class="bottom-nav-item <?= navActive('/', $cp) ?>"><span class="bn-icon">🏠</span><span>خانه</span></a>
    <a href="<?= BASE ?>/doctors"        class="bottom-nav-item <?= navActive('/doctors', $cp) ?>"><span class="bn-icon">🩺</span><span>پزشکان</span></a>
    <a href="<?= BASE ?>/online-consult" class="bottom-nav-item cta-item"><span class="bn-icon">💬</span><span>مشاوره</span></a>
    <a href="<?= BASE ?>/specialties"    class="bottom-nav-item <?= navActive('/specialties', $cp) ?>"><span class="bn-icon">📋</span><span>تخصص‌ها</span></a>
    <a href="<?= BASE ?>/articles"       class="bottom-nav-item <?= navActive('/articles', $cp) ?>"><span class="bn-icon">📰</span><span>مجله</span></a>
  </div>
</nav>
