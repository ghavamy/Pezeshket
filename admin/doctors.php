<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/auth.php';

if (!function_exists('h')) {
    function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}

$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$flash  = '';

// ── DELETE ───────────────────────────────────────────────────
if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM doctors WHERE id = ?")->execute([$id]);
    header('Location: ' . BASE . '/admin/doctors?flash=deleted');
    exit;
}

// ── SAVE (insert or update) ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']      ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $city      = trim($_POST['city']      ?? '');
    $about     = trim($_POST['about']     ?? '');
    $avatar    = trim($_POST['avatar']    ?? '');
    $color     = trim($_POST['color']     ?? 'grad-green');
    $exp       = (int)($_POST['exp']      ?? 0);
    $fee       = (int)($_POST['fee']      ?? 0);
    $rating    = (float)($_POST['rating'] ?? 0.0);
    $available = isset($_POST['available']) ? 1 : 0;

    // JSON arrays – one per line in textarea
    $education = json_encode(array_values(array_filter(array_map('trim', explode("\n", $_POST['education'] ?? '')))));
    $skills    = json_encode(array_values(array_filter(array_map('trim', explode("\n", $_POST['skills']    ?? '')))));
    $reviews   = $_POST['id'] ? (string)($_POST['reviews_raw'] ?? '[]') : '[]';

    if ($_POST['id']) {
        // UPDATE
        $pdo->prepare("UPDATE doctors SET name=?, specialty=?, city=?, about=?, avatar=?, color=?,
                        exp=?, fee=?, rating=?, available=?, education=?, skills=?
                        WHERE id=?")
            ->execute([$name, $specialty, $city, $about, $avatar, $color,
                       $exp, $fee, $rating, $available, $education, $skills, (int)$_POST['id']]);
        header('Location: ' . BASE . '/admin/doctors?flash=updated');
    } else {
        // INSERT
        $pdo->prepare("INSERT INTO doctors (name, specialty, city, about, avatar, color,
                        exp, fee, rating, available, education, skills, reviews)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$name, $specialty, $city, $about, $avatar, $color,
                       $exp, $fee, $rating, $available, $education, $skills, '[]']);
        header('Location: ' . BASE . '/admin/doctors?flash=added');
    }
    exit;
}

// ── LOAD ONE for edit ────────────────────────────────────────
$doctor = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $doctor = $stmt->fetch();
    if ($doctor) {
        $doctor['education_text'] = implode("\n", json_decode($doctor['education'], true) ?? []);
        $doctor['skills_text']    = implode("\n", json_decode($doctor['skills'],    true) ?? []);
    }
}

// ── LIST ─────────────────────────────────────────────────────
$doctors = $pdo->query("SELECT id, name, specialty, city, rating, fee, available FROM doctors ORDER BY id DESC")->fetchAll();

if (isset($_GET['flash'])) {
    $flash = match($_GET['flash']) {
        'deleted' => 'پزشک با موفقیت حذف شد.',
        'updated' => 'اطلاعات پزشک به‌روز شد.',
        'added'   => 'پزشک جدید اضافه شد.',
        default   => '',
    };
}

$adminTitle = ($action === 'edit' && $doctor) ? 'ویرایش پزشک' : ($action === 'add' ? 'افزودن پزشک' : 'مدیریت پزشکان');
$adminPage  = 'doctors';

$colorMap = [
    'grad-green'  => 'linear-gradient(135deg,#0dbf8c,#09a97a)',
    'grad-blue'   => 'linear-gradient(135deg,#2368e8,#4388f7)',
    'grad-purple' => 'linear-gradient(135deg,#7c3aed,#a78bfa)',
    'grad-orange' => 'linear-gradient(135deg,#f59e0b,#f97316)',
    'grad-teal'   => 'linear-gradient(135deg,#06b6d4,#0891b2)',
    'grad-rose'   => 'linear-gradient(135deg,#f43f5e,#e11d48)',
];

include __DIR__ . '/layout.php';
?>

<?php if ($flash): ?>
  <div class="admin-toast admin-toast-success show" style="position:static;opacity:1;transform:none;margin-bottom:16px;max-width:none;border-radius:10px;">
    <?= h($flash) ?>
  </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<!-- ═══ LIST VIEW ═══════════════════════════════════════════ -->
<div class="admin-card">
  <div class="admin-card-head">
    <h2>پزشکان (<?= count($doctors) ?>)</h2>
    <a href="<?= BASE ?>/admin/doctors?action=add" class="btn btn-primary btn-sm">+ افزودن پزشک</a>
  </div>

  <?php if (count($doctors) === 0): ?>
    <div class="admin-empty">
      <div class="empty-icon">🩺</div>
      <p>هیچ پزشکی یافت نشد.</p>
      <a href="<?= BASE ?>/admin/doctors?action=add" class="btn btn-primary">افزودن اولین پزشک</a>
    </div>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th>
          <th>نام</th>
          <th>تخصص</th>
          <th>شهر</th>
          <th>امتیاز</th>
          <th>ویزیت (تومان)</th>
          <th>وضعیت</th>
          <th>عملیات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($doctors as $d): ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?= h($d['name']) ?></td>
          <td><?= h($d['specialty']) ?></td>
          <td><?= h($d['city']) ?></td>
          <td>⭐ <?= $d['rating'] ?></td>
          <td><?= number_format((int)$d['fee']) ?></td>
          <td><?= $d['available'] ? '<span class="badge badge-green">نوبت دارد</span>' : '<span class="badge badge-red">نوبت ندارد</span>' ?></td>
          <td>
            <div class="actions">
              <a href="<?= BASE ?>/doctors/<?= $d['id'] ?>" target="_blank" class="btn btn-ghost btn-sm" title="مشاهده در سایت">👁</a>
              <a href="<?= BASE ?>/admin/doctors?action=edit&id=<?= $d['id'] ?>" class="btn btn-warn btn-sm">✏️ ویرایش</a>
              <button onclick="confirmDelete('<?= BASE ?>/admin/doctors?action=delete&id=<?= $d['id'] ?>','<?= h($d['name']) ?>')"
                      class="btn btn-danger btn-sm">🗑 حذف</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php else: ?>
<!-- ═══ ADD / EDIT FORM ═══════════════════════════════════ -->
<?php
$isEdit = ($action === 'edit' && $doctor);
$formId = $isEdit ? $doctor['id'] : 0;
$v = $isEdit ? $doctor : [
    'name'=>'','specialty'=>'','city'=>'','about'=>'','avatar'=>'👨‍⚕️',
    'color'=>'grad-green','exp'=>5,'fee'=>200000,'rating'=>4.5,'available'=>1,
    'education_text'=>'','skills_text'=>'',
];
?>
<div style="margin-bottom:14px;">
  <a href="<?= BASE ?>/admin/doctors" class="btn btn-ghost btn-sm">← بازگشت به لیست</a>
</div>
<div class="admin-card">
  <form method="POST" action="<?= BASE ?>/admin/doctors">
    <input type="hidden" name="id" value="<?= $formId ?>">
    <?php if ($isEdit): ?>
      <input type="hidden" name="reviews_raw" value="<?= h($doctor['reviews'] ?? '[]') ?>">
    <?php endif; ?>

    <div class="admin-form">

      <div class="admin-form-row">
        <div class="admin-field">
          <label>نام کامل پزشک *</label>
          <input type="text" name="name" required value="<?= h($v['name']) ?>" placeholder="دکتر ...">
        </div>
        <div class="admin-field">
          <label>تخصص *</label>
          <input type="text" name="specialty" required value="<?= h($v['specialty']) ?>" placeholder="مثال: قلب و عروق">
        </div>
      </div>

      <div class="admin-form-row">
        <div class="admin-field">
          <label>شهر *</label>
          <input type="text" name="city" required value="<?= h($v['city']) ?>" placeholder="تهران">
        </div>
        <div class="admin-field">
          <label>آواتار (ایموجی) *</label>
          <input type="text" name="avatar" required value="<?= h($v['avatar']) ?>" placeholder="👨‍⚕️">
        </div>
      </div>

      <div class="admin-form-row triple">
        <div class="admin-field">
          <label>سال‌های تجربه</label>
          <input type="number" name="exp" min="0" max="60" value="<?= (int)$v['exp'] ?>">
        </div>
        <div class="admin-field">
          <label>حق ویزیت (تومان)</label>
          <input type="number" name="fee" min="0" value="<?= (int)$v['fee'] ?>">
        </div>
        <div class="admin-field">
          <label>امتیاز (۰ تا ۵)</label>
          <input type="number" name="rating" min="0" max="5" step="0.1" value="<?= (float)$v['rating'] ?>">
        </div>
      </div>

      <div class="admin-field">
        <label>درباره پزشک</label>
        <textarea name="about" placeholder="توضیح کوتاه درباره پزشک..."><?= h($v['about']) ?></textarea>
      </div>

      <div class="admin-form-row">
        <div class="admin-field">
          <label>تحصیلات (هر خط یک مورد)</label>
          <textarea name="education" placeholder="دکترای پزشکی — دانشگاه تهران&#10;فلوشیپ قلب — دانشگاه شیراز"><?= h($v['education_text']) ?></textarea>
        </div>
        <div class="admin-field">
          <label>مهارت‌ها (هر خط یک مورد)</label>
          <textarea name="skills" placeholder="اکوکاردیوگرافی&#10;کاتتریزاسیون قلبی"><?= h($v['skills_text']) ?></textarea>
        </div>
      </div>

      <div class="admin-field">
        <label>رنگ کارت</label>
        <div class="palette-grid" id="colorSwatches">
          <?php foreach ($colorMap as $cls => $grad):
              $sel = ($v['color'] ?? 'grad-green') === $cls ? 'selected' : '';
          ?>
          <div class="palette-swatch <?= $sel ?>" style="background:<?= $grad ?>"
               data-color="<?= $cls ?>" onclick="selectColor(this)" title="<?= $cls ?>"></div>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="color" id="colorInput" value="<?= h($v['color'] ?? 'grad-green') ?>">
      </div>

      <label class="admin-check-label">
        <input type="checkbox" name="available" value="1" <?= $v['available'] ? 'checked' : '' ?>>
        نوبت‌دهی فعال است
      </label>

      <div>
        <button type="submit" class="btn btn-primary btn-lg">
          <?= $isEdit ? '💾 ذخیره تغییرات' : '➕ افزودن پزشک' ?>
        </button>
        <a href="<?= BASE ?>/admin/doctors" class="btn btn-ghost btn-lg" style="margin-right:10px;">انصراف</a>
      </div>

    </div>
  </form>
</div>
<?php endif; ?>

<script>
function selectColor(el) {
    document.querySelectorAll('#colorSwatches .palette-swatch').forEach(s => s.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('colorInput').value = el.dataset.color;
}
</script>

<?php include __DIR__ . '/layout_foot.php'; ?>
