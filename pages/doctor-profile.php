<?php
$doctor = getDoctorById($doctorId);
if (!$doctor) { header('Location: ' . BASE . '/doctors'); exit; }

$title       = $doctor['name'];
$description = "پروفایل دکتر {$doctor['name']} - {$doctor['specialty']} در شهر {$doctor['city']}. نمره {$doctor['rating']}/5، {$doctor['exp']} سال سابقه کار.";

$availableDays = [
    ['name' => 'شنبه',     'label' => 'شنبه ۱۶ آبان',     'busy' => false],
    ['name' => 'یک‌شنبه',  'label' => 'یک‌شنبه ۱۷ آبان',  'busy' => false],
    ['name' => 'دوشنبه',   'label' => 'دوشنبه ۱۸ آبان',   'busy' => false],
    ['name' => 'سه‌شنبه',  'label' => 'سه‌شنبه ۱۹ آبان',  'busy' => false],
    ['name' => 'چهارشنبه', 'label' => 'چهارشنبه ۲۰ آبان', 'busy' => true ],
    ['name' => 'پنج‌شنبه', 'label' => 'پنج‌شنبه ۲۱ آبان', 'busy' => false],
];
$timeSlots = [
    ['time' => '۹:۰۰',  'busy' => false], ['time' => '۹:۳۰',  'busy' => false],
    ['time' => '۱۰:۰۰', 'busy' => true ], ['time' => '۱۰:۳۰', 'busy' => false],
    ['time' => '۱۱:۰۰', 'busy' => true ], ['time' => '۱۱:۳۰', 'busy' => false],
    ['time' => '۱۴:۰۰', 'busy' => false], ['time' => '۱۴:۳۰', 'busy' => false],
    ['time' => '۱۵:۰۰', 'busy' => true ],
];

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="profile-hero">
  <div class="section-inner">
    <div class="breadcrumb">
      <a href="<?= BASE ?>/">خانه</a><span>/</span>
      <a href="<?= BASE ?>/doctors">پزشکان</a><span>/</span>
      <span><?= h($doctor['name']) ?></span>
    </div>
    <div class="profile-header">
      <div class="profile-avatar"><?= $doctor['avatar'] ?></div>
      <div class="profile-info">
        <h1><?= h($doctor['name']) ?></h1>
        <span class="spec-tag">متخصص <?= h($doctor['specialty']) ?></span>
        <div class="profile-meta">
          <span class="profile-meta-item">⭐ <?= $doctor['rating'] ?></span>
          <span class="profile-meta-item">🕐 <?= $doctor['exp'] ?> سال تجربه</span>
          <span class="profile-meta-item">📍 <?= h($doctor['city']) ?></span>
          <span class="profile-meta-item">
            <?php if ($doctor['available']): ?>
              <span class="badge badge-green">نوبت دارد</span>
            <?php else: ?>
              <span class="badge badge-red">نوبت ندارد</span>
            <?php endif; ?>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="section-inner">
    <div class="profile-layout">
      <div>
        <div class="profile-tabs">
          <div class="profile-tab active" onclick="switchTab('about')">درباره پزشک</div>
          <div class="profile-tab" onclick="switchTab('schedule')">زمان‌بندی</div>
          <div class="profile-tab" onclick="switchTab('reviews')">نظرات (<?= count($doctor['reviews']) ?>)</div>
          <div class="profile-tab" onclick="switchTab('info')">اطلاعات مطب</div>
        </div>

        <!-- About -->
        <div class="profile-tab-content active" id="tab-about">
          <h3 style="margin-bottom:12px;">معرفی</h3>
          <p style="font-size:15px;line-height:2;"><?= h($doctor['about']) ?></p>
          <hr class="divider">
          <h3 style="margin-bottom:14px;">تخصص‌ها</h3>
          <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px;">
            <?php foreach ($doctor['skills'] as $sk): ?>
            <span class="badge badge-blue"><?= h($sk) ?></span>
            <?php endforeach; ?>
          </div>
          <hr class="divider">
          <h3 style="margin-bottom:14px;">تحصیلات</h3>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <?php foreach ($doctor['education'] as $edu): ?>
            <div style="display:flex;gap:16px;align-items:flex-start;">
              <div style="width:10px;height:10px;border-radius:50%;background:var(--blue);margin-top:6px;flex-shrink:0;"></div>
              <p style="margin:0;font-size:14px;"><?= h($edu) ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Schedule -->
        <div class="profile-tab-content" id="tab-schedule">
          <h3 style="margin-bottom:16px;">انتخاب روز و ساعت</h3>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
            <?php foreach ($availableDays as $day): ?>
            <div class="time-slot <?= $day['busy'] ? 'busy' : '' ?>"
                 <?= !$day['busy'] ? "onclick=\"selectDay(this,'".h($day['label'])."')\"" : '' ?>>
              <?= h($day['name']) ?><br><small><?= h($day['label']) ?></small>
            </div>
            <?php endforeach; ?>
          </div>
          <h3 style="margin-bottom:12px;">ساعت‌های خالی</h3>
          <div class="time-slots">
            <?php foreach ($timeSlots as $t): ?>
            <div class="time-slot <?= $t['busy'] ? 'busy' : '' ?>"
                 <?= !$t['busy'] ? "onclick=\"selectTime(this,'".h($t['time'])."')\"" : '' ?>>
              <?= h($t['time']) ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Reviews -->
        <div class="profile-tab-content" id="tab-reviews">
          <?php if (count($doctor['reviews']) === 0): ?>
            <p style="text-align:center;padding:30px;color:var(--text-muted);">هنوز نظری ثبت نشده</p>
          <?php else: ?>
            <?php foreach ($doctor['reviews'] as $r): ?>
            <div class="review-card">
              <div class="rev-header">
                <span class="rev-name"><?= h($r['name']) ?></span>
                <span class="rev-stars"><?= str_repeat('★', $r['stars']) . str_repeat('☆', 5 - $r['stars']) ?></span>
              </div>
              <p><?= h($r['text']) ?></p>
              <small style="color:var(--text-muted);"><?= h($r['date']) ?></small>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="profile-tab-content" id="tab-info">
          <div style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;gap:14px;align-items:flex-start;padding:16px;border:1px solid var(--border);border-radius:12px;">
              <div style="font-size:24px;">📍</div>
              <div><strong style="display:block;margin-bottom:4px;">آدرس</strong><span style="font-size:14px;color:var(--text-sub);"><?= h($doctor['address']) ?></span></div>
            </div>
            <div style="display:flex;gap:14px;align-items:flex-start;padding:16px;border:1px solid var(--border);border-radius:12px;">
              <div style="font-size:24px;">📞</div>
              <div><strong style="display:block;margin-bottom:4px;">تلفن</strong><span style="font-size:14px;color:var(--text-sub);"><?= h($doctor['phone']) ?></span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Booking sidebar -->
      <div class="profile-aside">
        <div class="booking-card">
          <h3>رزرو نوبت</h3>
          <div class="booking-price">
            <?= fmtFee($doctor['fee']) ?> <small>تومان / ویزیت</small>
          </div>
          <form id="bookingForm" data-docid="<?= $doctor['id'] ?>">
            <div class="form-group">
              <label>نام و نام خانوادگی</label>
              <input type="text" id="bName" placeholder="نام شما" required>
            </div>
            <div class="form-group">
              <label>شماره موبایل</label>
              <input type="tel" id="bPhone" placeholder="۰۹۱۲۰۰۰۰۰۰۰" required>
            </div>
            <div class="form-group">
              <label>تاریخ</label>
              <select id="bDate">
                <?php foreach ($availableDays as $day): if ($day['busy']) continue; ?>
                <option><?= h($day['label']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>ساعت</label>
              <select id="bTime">
                <?php foreach ($timeSlots as $t): if ($t['busy']) continue; ?>
                <option><?= h($t['time']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:4px;">ثبت نوبت</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal">
    <div style="text-align:center;padding:10px 0;">
      <div style="font-size:60px;margin-bottom:16px;">🎉</div>
      <h3 style="margin-bottom:8px;">نوبت شما ثبت شد!</h3>
      <p id="confirmMsg" style="font-size:14px;margin-bottom:20px;"></p>
      <div id="confirmRef" style="background:var(--bg);border-radius:10px;padding:14px;margin-bottom:20px;font-size:14px;font-weight:600;color:var(--blue);"></div>
      <button class="btn btn-primary btn-block" onclick="closeModal('confirmModal')">باشه، ممنون!</button>
    </div>
  </div>
</div>

<script>
function switchTab(name) {
    document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.profile-tab-content').forEach(t => t.classList.remove('active'));
    const tabs = ['about', 'schedule', 'reviews', 'info'];
    document.querySelectorAll('.profile-tab')[tabs.indexOf(name)].classList.add('active');
    document.getElementById('tab-' + name).classList.add('active');
}
function selectDay(el, day) {
    document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('bDate').value = day;
}
function selectTime(el, time) {
    document.querySelectorAll('#tab-schedule .time-slot').forEach(s => s.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('bTime').value = time;
}
document.getElementById('bookingForm').addEventListener('submit', async e => {
    e.preventDefault();
    const form = e.target;
    const body = {
        doctorId: form.dataset.docid,
        name:     document.getElementById('bName').value.trim(),
        phone:    document.getElementById('bPhone').value.trim(),
        date:     document.getElementById('bDate').value,
        time:     document.getElementById('bTime').value,
    };
    if (!body.name || !body.phone) { showToast('لطفاً همه فیلدها را پر کنید', 'error'); return; }
    const res  = await fetch(BASE + '/api/appointment', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    document.getElementById('confirmMsg').textContent = 'نوبت شما برای <?= h($doctor['name']) ?> ثبت شد.';
    document.getElementById('confirmRef').textContent = 'کد پیگیری: ' + data.ref;
    openModal('confirmModal');
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
