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
    <script>/* menu réduit : appliqué avant l'affichage pour que la page ne saute pas */
        try { if (localStorage.getItem('adminNav') === 'mini') { document.documentElement.classList.add('nav-mini'); } } catch (e) {}
    </script>
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<div class="main">
    <?php require __DIR__ . '/partials/topbar.php'; ?>
    <main class="content"><?= $content ?></main>
</div>
<?php require __DIR__ . '/partials/toasts.php'; ?>
<?php require __DIR__ . '/partials/confirm.php'; ?>
<script src="<?= e(asset('Views/BackOffice/assets/js/admin.js')) ?>"></script>
<?php foreach ($scripts ?? [] as $script): /* fichiers demandés par la page */ ?>
<script src="<?= e(asset('Views/BackOffice/assets/js/' . $script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
