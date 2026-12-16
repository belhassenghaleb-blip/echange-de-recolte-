<?php
/** Menu de l'administration. @var string $currentPage @var int $nbSignalees */
$menu = [
    'admin'              => ['icon' => 'dashboard', 'label' => t('admin.dashboard')],
    'admin-annonces'     => ['icon' => 'listings', 'label' => t('nav.listings')],
    'admin-propositions' => ['icon' => 'exchange', 'label' => t('admin.all_proposals')],
    'admin-signalements' => ['icon' => 'flag', 'label' => t('field.reports')],
    'admin-membres'      => ['icon' => 'members', 'label' => t('admin.members')],
];
?>
<aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(url('admin')) ?>">
        <img src="<?= e(asset('Views/FrontOffice/assets/img/logo.png')) ?>" alt="<?= e(t('site.logo_alt')) ?>" width="48" height="48">
        <span><?= e(t('admin.title')) ?></span>
    </a>
    <button class="icon-btn sidebar-close" type="button" data-menu-close aria-label="<?= e(t('admin.close')) ?>"><?= icon('close') ?></button>
    <nav class="menu" aria-label="<?= e(t('admin.nav_label')) ?>">
        <?php foreach ($menu as $page => $m): ?>
            <a href="<?= e(url($page)) ?>"<?= $currentPage === $page ? ' class="active" aria-current="page"' : '' ?>>
                <?= icon($m['icon']) ?> <span><?= e($m['label']) ?></span>
                <?php if ($page === 'admin-signalements' && $nbSignalees > 0): ?>
                    <span class="count" title="<?= e(t('admin.reported_badge', ['n' => $nbSignalees])) ?>"><?= $nbSignalees ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <nav class="menu menu-bottom">
        <a href="<?= e(url('annonces')) ?>"><?= icon('site') ?> <span><?= e(t('admin.see_site')) ?></span></a>
    </nav>
</aside>
<div class="overlay" data-menu-close hidden></div>
