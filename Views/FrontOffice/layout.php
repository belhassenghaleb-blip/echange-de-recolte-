<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Échanges de récoltes') ?> – Racines de Demain</title>
    <link rel="stylesheet" href="<?= e(asset('Views/FrontOffice/assets/css/style.css')) ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<main class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <?= $content ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?= e(asset('Views/FrontOffice/assets/js/app.js')) ?>"></script>
</body>
</html>
