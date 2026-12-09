<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h($title ?? 'پزشکت') ?> | پزشکت</title>
  <meta name="description" content="<?= h($description ?? 'پزشکت — پلتفرم جامع سلامت آنلاین. پزشک متخصص پیدا کن، نوبت بگیر و مشاوره آنلاین داشته باش.') ?>">
  <link rel="icon" type="image/png" href="<?= BASE ?>/images/لوگوی شرکت.png">
  <link rel="stylesheet" href="<?= BASE ?>/public/css/styles.css">
  <?php if (file_exists(__DIR__ . '/../public/css/palette.css')): ?>
  <link rel="stylesheet" href="<?= BASE ?>/public/css/palette.css?v=<?= filemtime(__DIR__ . '/../public/css/palette.css') ?>">
  <?php endif; ?>
  <script>const BASE = <?= json_encode(BASE) ?>;</script>
</head>
<body>
