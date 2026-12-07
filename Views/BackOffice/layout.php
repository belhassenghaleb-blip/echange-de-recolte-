<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Administration') ?> – Administration</title>
    <link rel="stylesheet" href="<?= e(asset('Views/BackOffice/assets/css/admin.css')) ?>">
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="content">
    <?php foreach (consume_flashes() as $m): ?>
        <div class="alert alert-<?= e($m['type']) ?>"><?= e($m['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<script src="<?= e(asset('Views/BackOffice/assets/js/admin.js')) ?>"></script>
</body>
</html>
