<?php /** @var ?array $user @var string $currentPage */ ?>
<aside class="sidebar">
    <span class="brand">🌾 <?= e(t('admin.title')) ?></span>
    <a class="<?= $currentPage === 'admin' ? 'active' : '' ?>" href="<?= e(url('admin')) ?>">📊 <?= e(t('admin.dashboard')) ?></a>
    <a class="<?= $currentPage === 'admin-annonces' ? 'active' : '' ?>" href="<?= e(url('admin-annonces')) ?>">📋 <?= e(t('nav.listings')) ?></a>
    <a href="<?= e(url('annonces')) ?>"><?= e(t('admin.see_site')) ?></a>
    <p class="who"><?= e(t('admin.connected', ['name' => ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')])) ?></p>
    <form method="post" action="<?= e(url('logout')) ?>">
        <?= csrf_field() ?>
        <button class="btn btn-light btn-sm" type="submit"><?= e(t('auth.logout')) ?></button>
    </form>
    <?php require __DIR__ . '/../../shared/lang_switch.php'; ?>
</aside>
