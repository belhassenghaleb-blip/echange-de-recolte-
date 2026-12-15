<?php /** @var string $content @var string $lang @var string $dir */ ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? t('admin.title')) ?> – <?= e(t('admin.title')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('Views/BackOffice/assets/css/admin.css')) ?>">
    <?php if ($dir === 'rtl'): ?>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;display=swap">
        <link rel="stylesheet" href="<?= e(asset('Views/BackOffice/assets/css/rtl.css')) ?>">
    <?php endif; ?>
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="content">
    <?php foreach ($flashes as $m): ?>
        <div class="alert alert-<?= e($m['type']) ?>"><?= e($m['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<script src="<?= e(asset('Views/BackOffice/assets/js/admin.js')) ?>"></script>
</body>
</html>
