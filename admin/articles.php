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
    $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
    header('Location: ' . BASE . '/admin/articles?flash=deleted');
    exit;
}

// ── SAVE ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']    ?? '');
    $summary  = trim($_POST['summary']  ?? '');
    $content  = trim($_POST['content']  ?? '');
    $cat      = trim($_POST['cat']      ?? '');
    $author   = trim($_POST['author']   ?? '');
    $authorId = (int)($_POST['authorId'] ?? 0);
    $date     = trim($_POST['date']     ?? date('Y/m/d'));
    $readtime = trim($_POST['readtime'] ?? '');
    $icon     = trim($_POST['icon']     ?? '📄');
    $color    = trim($_POST['color']    ?? 'grad-blue');

    if ($_POST['id']) {
        $pdo->prepare("UPDATE articles SET title=?,summary=?,content=?,cat=?,author=?,authorId=?,
                        date=?,readtime=?,icon=?,color=? WHERE id=?")
            ->execute([$title,$summary,$content,$cat,$author,$authorId,$date,$readtime,$icon,$color,(int)$_POST['id']]);
        header('Location: ' . BASE . '/admin/articles?flash=updated');
    } else {
        $pdo->prepare("INSERT INTO articles (title,summary,content,cat,author,authorId,date,readtime,icon,color)
                        VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([$title,$summary,$content,$cat,$author,$authorId,$date,$readtime,$icon,$color]);
        header('Location: ' . BASE . '/admin/articles?flash=added');
    }
    exit;
}

// ── LOAD ONE ─────────────────────────────────────────────────
$article = null;
if (($action === 'edit') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
}

// ── LIST ─────────────────────────────────────────────────────
$articles = $pdo->query("SELECT id, title, cat, author, date FROM articles ORDER BY id DESC")->fetchAll();

if (isset($_GET['flash'])) {
    $flash = match($_GET['flash']) {
        'deleted' => 'مقاله حذف شد.',
        'updated' => 'مقاله به‌روز شد.',
        'added'   => 'مقاله جدید اضافه شد.',
        default   => '',
    };
}

// Doctor list for author selector
$doctorList = $pdo->query("SELECT id, name FROM doctors ORDER BY name ASC")->fetchAll();

$adminTitle = ($action === 'edit' && $article) ? 'ویرایش مقاله' : ($action === 'add' ? 'افزودن مقاله' : 'مدیریت مقالات');
$adminPage  = 'articles';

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
    <h2>مقالات (<?= count($articles) ?>)</h2>
    <a href="<?= BASE ?>/admin/articles?action=add" class="btn btn-primary btn-sm">+ افزودن مقاله</a>
  </div>

  <?php if (count($articles) === 0): ?>
    <div class="admin-empty">
      <div class="empty-icon">📰</div>
      <p>هیچ مقاله‌ای یافت نشد.</p>
      <a href="<?= BASE ?>/admin/articles?action=add" class="btn btn-primary">افزودن اولین مقاله</a>
    </div>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr><th>#</th><th>عنوان</th><th>دسته</th><th>نویسنده</th><th>تاریخ</th><th>عملیات</th></tr>
      </thead>
      <tbody>
        <?php foreach ($articles as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= h(mb_substr($a['title'], 0, 36)) ?>…</td>
          <td><span class="badge badge-blue"><?= h($a['cat']) ?></span></td>
          <td><?= h($a['author']) ?></td>
          <td style="font-size:12px;color:var(--text-muted);"><?= h($a['date']) ?></td>
          <td>
            <div class="actions">
              <a href="<?= BASE ?>/articles/<?= $a['id'] ?>" target="_blank" class="btn btn-ghost btn-sm">👁</a>
              <a href="<?= BASE ?>/admin/articles?action=edit&id=<?= $a['id'] ?>" class="btn btn-warn btn-sm">✏️ ویرایش</a>
              <button onclick="confirmDelete('<?= BASE ?>/admin/articles?action=delete&id=<?= $a['id'] ?>','<?= h($a['title']) ?>')"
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
$isEdit = ($action === 'edit' && $article);
$formId = $isEdit ? $article['id'] : 0;
$v = $isEdit ? $article : [
    'title'=>'','summary'=>'','content'=>'','cat'=>'','author'=>'','authorId'=>0,
    'date'=>'','readtime'=>'۵ دقیقه','icon'=>'📄','color'=>'grad-blue',
];
?>
<div style="margin-bottom:14px;">
  <a href="<?= BASE ?>/admin/articles" class="btn btn-ghost btn-sm">← بازگشت</a>
</div>
<div class="admin-card">
  <form method="POST" action="<?= BASE ?>/admin/articles">
    <input type="hidden" name="id" value="<?= $formId ?>">
    <div class="admin-form">

      <div class="admin-form-row solo">
        <div class="admin-field">
          <label>عنوان مقاله *</label>
          <input type="text" name="title" required value="<?= h($v['title']) ?>" placeholder="عنوان مقاله را وارد کنید">
        </div>
      </div>

      <div class="admin-form-row">
        <div class="admin-field">
          <label>دسته‌بندی *</label>
          <input type="text" name="cat" required value="<?= h($v['cat']) ?>" placeholder="قلب، پوست، تغذیه، ...">
        </div>
        <div class="admin-field">
          <label>زمان مطالعه</label>
          <input type="text" name="readtime" value="<?= h($v['readtime']) ?>" placeholder="۵ دقیقه">
        </div>
      </div>

      <div class="admin-form-row">
        <div class="admin-field">
          <label>نویسنده *</label>
          <input type="text" name="author" required value="<?= h($v['author']) ?>" placeholder="نام نویسنده">
        </div>
        <div class="admin-field">
          <label>پروفایل پزشک نویسنده</label>
          <select name="authorId">
            <option value="0">— انتخاب کنید (اختیاری) —</option>
            <?php foreach ($doctorList as $doc): ?>
              <option value="<?= $doc['id'] ?>" <?= (int)$v['authorId'] === $doc['id'] ? 'selected' : '' ?>>
                <?= h($doc['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="admin-form-row">
        <div class="admin-field">
          <label>تاریخ انتشار</label>
          <input type="text" name="date" value="<?= h($v['date']) ?>" placeholder="1403/09/15">
        </div>
        <div class="admin-field">
          <label>آیکن (ایموجی)</label>
          <input type="text" name="icon" value="<?= h($v['icon']) ?>" placeholder="📄">
        </div>
      </div>

      <div class="admin-field">
        <label>خلاصه مقاله</label>
        <textarea name="summary" placeholder="یک پاراگراف کوتاه درباره محتوا..."><?= h($v['summary']) ?></textarea>
      </div>

      <div class="admin-field">
        <label>متن کامل مقاله (HTML مجاز است)</label>
        <textarea name="content" style="min-height:220px;" placeholder="<p>متن مقاله را اینجا بنویسید...</p>"><?= h($v['content']) ?></textarea>
        <span class="field-hint">تگ‌های HTML مثل &lt;p&gt;، &lt;h2&gt;، &lt;ul&gt;، &lt;strong&gt; پشتیبانی می‌شوند.</span>
      </div>

      <div class="admin-field">
        <label>رنگ کارت</label>
        <div class="palette-grid" id="colorSwatches">
          <?php foreach ($colorMap as $cls => $grad):
              $sel = $v['color'] === $cls ? 'selected' : ''; ?>
          <div class="palette-swatch <?= $sel ?>" style="background:<?= $grad ?>"
               data-color="<?= $cls ?>" onclick="selectColor(this)" title="<?= $cls ?>"></div>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="color" id="colorInput" value="<?= h($v['color']) ?>">
      </div>

      <div>
        <button type="submit" class="btn btn-primary btn-lg">
          <?= $isEdit ? '💾 ذخیره تغییرات' : '➕ افزودن مقاله' ?>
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
