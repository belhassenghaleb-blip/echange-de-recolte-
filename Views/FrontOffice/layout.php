<?php /** @var string $content @var string $lang @var string $dir @var string $jsTexts */ ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? t('site.module')) ?> – <?= e(t('site.name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('Views/FrontOffice/assets/css/style.css')) ?>">
    <?php if ($dir === 'rtl'): ?>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&amp;display=swap">
        <link rel="stylesheet" href="<?= e(asset('Views/FrontOffice/assets/css/rtl.css')) ?>">
    <?php endif; ?>
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <?= $content ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/chatbot.php'; ?>
<script type="application/json" id="i18n"><?= $jsTexts ?></script>
<script src="<?= e(asset('Views/FrontOffice/assets/js/app.js')) ?>"></script>
<script src="<?= e(asset('Views/FrontOffice/assets/js/chatbot.js')) ?>"></script>
</body>
</html>
