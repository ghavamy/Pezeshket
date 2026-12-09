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

if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM specialties WHERE id = ?")->execute([$id]);
    header('Location: ' . BASE . '/admin/specialties?flash=deleted');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $icon  = trim($_POST['icon']  ?? '🏥');
    $color = trim($_POST['color'] ?? 'grad-green');
    $count = (int)($_POST['count'] ?? 0);

    if ($_POST['id']) {
        $pdo->prepare("UPDATE specialties SET name=?,icon=?,color=?,count=? WHERE id=?")
            ->execute([$name,$icon,$color,$count,(int)$_POST['id']]);
        header('Location: ' . BASE . '/admin/specialties?flash=updated');
    } else {
        $pdo->prepare("INSERT INTO specialties (name,icon,color,count) VALUES (?,?,?,?)")
            ->execute([$name,$icon,$color,$count]);
        header('Location: ' . BASE . '/admin/specialties?flash=added');
    }
    exit;
}

$specialty = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM specialties WHERE id = ?");
    $stmt->execute([$id]);
    $specialty = $stmt->fetch();
}

$specialties = $pdo->query("SELECT * FROM specialties ORDER BY name ASC")->fetchAll();

if (isset($_GET['flash'])) {
    $flash = match($_GET['flash']) {
        'deleted' => 'تخصص حذف شد.',
        'updated' => 'تخصص به‌روز شد.',
        'added'   => 'تخصص جدید اضافه شد.',
        default   => '',
    };
}

$adminTitle = ($action === 'edit' && $specialty) ? 'ویرایش تخصص' : ($action === 'add' ? 'افزودن تخصص' : 'مدیریت تخصص‌ها');
$adminPage  = 'specialties';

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
  <div class="admin-alert admin-toast admin-toast-success show" style="position:static;opacity:1;transform:none;margin-bottom:16px;max-width:none;">
    <?= h($flash) ?>
  </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<div class="admin-card">
  <div class="admin-card-head">
    <h2>تخصص‌ها (<?= count($specialties) ?>)</h2>
    <a href="<?= BASE ?>/admin/specialties?action=add" class="btn btn-primary btn-sm">+ افزودن تخصص</a>
  </div>

  <?php if (count($specialties) === 0): ?>
    <div class="admin-empty">
      <div class="empty-icon">📋</div>
      <p>هیچ تخصصی یافت نشد.</p>
      <a href="<?= BASE ?>/admin/specialties?action=add" class="btn btn-primary">افزودن اولین تخصص</a>
    </div>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr><th>#</th><th>آیکن</th><th>نام تخصص</th><th>تعداد پزشک</th><th>توضیحات</th><th>عملیات</th></tr>
      </thead>
      <tbody>
        <?php foreach ($specialties as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td style="font-size:22px;"><?= $s['icon'] ?></td>
          <td><?= h($s['name']) ?></td>
          <td><?= $s['count'] ?></td>
          <td style="color:var(--text-muted); font-size:13px;">
              <?= h($s['desc'] ?? '') ?>
          </td>
          <td>
            <div class="actions">
              <a href="<?= BASE ?>/admin/specialties?action=edit&id=<?= $s['id'] ?>" class="btn btn-warn btn-sm">✏️ ویرایش</a>
              <button onclick="confirmDelete('<?= BASE ?>/admin/specialties?action=delete&id=<?= $s['id'] ?>','<?= h($s['name']) ?>')"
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
<?php
$isEdit = ($action === 'edit' && $specialty);
$formId = $isEdit ? $specialty['id'] : 0;
$v = $isEdit ? $specialty : ['name'=>'','icon'=>'🏥','color'=>'grad-green','count'=>0];
?>
<div style="margin-bottom:14px;">
  <a href="<?= BASE ?>/admin/specialties" class="btn btn-ghost btn-sm">← بازگشت</a>
</div>
<div class="admin-card">
  <form method="POST" action="<?= BASE ?>/admin/specialties">
    <input type="hidden" name="id" value="<?= $formId ?>">
    <div class="admin-form">
      <div class="admin-form-row">
        <div class="admin-field">
          <label>نام تخصص *</label>
          <input type="text" name="name" required value="<?= h($v['name']) ?>" placeholder="قلب و عروق">
        </div>
        <div class="admin-field">
          <label>آیکن (ایموجی) *</label>
          <input type="text" name="icon" required value="<?= h($v['icon']) ?>" placeholder="❤️">
        </div>
      </div>
      <div class="admin-form-row">
        <div class="admin-field">
          <label>تعداد پزشک نمایشی</label>
          <input type="number" name="count" min="0" value="<?= (int)$v['count'] ?>">
          <span class="field-hint">عدد نمایشی روی کارت تخصص</span>
        </div>
      </div>
      <div class="admin-field">
        <label>توضیحات (Description)</label>
        <textarea name="desc" class="admin-input" rows="3" placeholder="توضیحات کوتاه درباره این تخصص..."><?= h($v['desc'] ?? '') ?></textarea>
      </div>
      <div>
        <button type="submit" class="btn btn-primary btn-lg">
          <?= $isEdit ? '💾 ذخیره تغییرات' : '➕ افزودن تخصص' ?>
        </button>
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
