<footer class="footer">
  <div class="footer-top">
    <div class="footer-brand">
      <a class="logo" href="<?= BASE ?>/" aria-label="پزشکت، صفحه اصلی"><img src="<?= BASE ?>/images/لوگوی شرکت.png" alt="لوگوی پزشکت"></a>
      <p>پلتفرم جامع سلامت آنلاین. پزشک مورد نظرتان را پیدا کنید، نوبت بگیرید و مشاوره آنلاین داشته باشید.</p>
      <div class="footer-social">
        <a href="#" title="اینستاگرام">📷</a>
        <a href="#" title="تلگرام">✈️</a>
        <a href="#" title="توییتر">🐦</a>
        <a href="#" title="لینکدین">💼</a>
      </div>
      <div class="footer-app-badges">
        <a class="app-badge" href="#"><span class="app-icon">🍎</span><span>App Store</span></a>
        <a class="app-badge" href="#"><span class="app-icon">🤖</span><span>Google Play</span></a>
      </div>
    </div>
    <div class="footer-col" id="fc1">
      <h4 onclick="toggleFooterCol('fc1')">خدمات</h4>
      <ul>
        <li><a href="<?= BASE ?>/doctors">پیدا کردن پزشک</a></li>
        <li><a href="<?= BASE ?>/online-consult">مشاوره آنلاین</a></li>
        <li><a href="<?= BASE ?>/specialties">تخصص‌ها</a></li>
        <li><a href="<?= BASE ?>/articles">مجله سلامت</a></li>
      </ul>
    </div>
    <div class="footer-col" id="fc2">
      <h4 onclick="toggleFooterCol('fc2')">اطلاعات</h4>
      <ul>
        <li><a href="<?= BASE ?>/about">درباره ما</a></li>
        <li><a href="<?= BASE ?>/contact">تماس با ما</a></li>
        <li><a href="<?= BASE ?>/faq">سوالات متداول</a></li>
        <li><a href="#">حریم خصوصی</a></li>
      </ul>
    </div>
    <div class="footer-col" id="fc3">
      <h4 onclick="toggleFooterCol('fc3')">تماس</h4>
      <ul>
        <li><a href="tel:02100000000">📞 ۰۲۱-۰۰۰۰۰۰۰۰</a></li>
        <li><a href="mailto:info@pezeshket.com">📧 info@pezeshket.com</a></li>
        <li><a href="#">📍 تهران، ایران</a></li>
        <li><a href="#">⏰ ۹ تا ۲۱ هر روز</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-bottom-inner">
      <span>© ۱۴۰۵ پزشکت — تمامی حقوق محفوظ است</span>
      <div>
        <a href="#">قوانین استفاده</a>
        <a href="#">حریم خصوصی</a>
        <a href="<?= BASE ?>/about">درباره ما</a>
      </div>
    </div>
  </div>
</footer>

<script src="<?= BASE ?>/public/js/app.js"></script>
</body>
</html>
