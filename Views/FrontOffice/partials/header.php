<?php /** @var ?array $user @var string $currentPage @var int $nonLues @var int $msgNonLus */ ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('annonces')) ?>">
            <img src="<?= e(asset('Views/FrontOffice/assets/img/logo.png')) ?>" alt="<?= e(t('site.logo_alt')) ?>" width="52" height="52">
            <span class="brand-tag"><?= e(t('site.module')) ?></span>
        </a>
        <nav class="nav">
            <a class="<?= $currentPage === 'annonces' ? 'active' : '' ?>" href="<?= e(url('annonces')) ?>"><?= e(t('nav.listings')) ?></a>
            <a class="<?= $currentPage === 'carte' ? 'active' : '' ?>" href="<?= e(url('carte')) ?>"><?= e(t('nav.map')) ?></a>
            <a class="<?= $currentPage === 'annonce-create' ? 'active' : '' ?>" href="<?= e(url('annonce-create')) ?>"><?= e(t('nav.publish')) ?></a>
            <?php if ($user): ?>
                <a class="<?= $currentPage === 'mes-annonces' ? 'active' : '' ?>" href="<?= e(url('mes-annonces')) ?>"><?= e(t('nav.my_listings')) ?></a>
                <a class="<?= $currentPage === 'mes-propositions' ? 'active' : '' ?>" href="<?= e(url('mes-propositions')) ?>"><?= e(t('nav.my_proposals')) ?></a>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <a href="<?= e(url('admin')) ?>"><?= e(t('nav.admin')) ?></a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
        <div class="user-box">
            <?php if ($user): ?>
                <a class="bell <?= $currentPage === 'notifications' ? 'active' : '' ?>"
                   href="<?= e(url('notifications')) ?>"
                   data-count-url="<?= e(url('notifications-count')) ?>"
                   title="<?= e(t('nav.notifications')) ?>" aria-label="<?= e(t('js.notifications', ['n' => $nonLues])) ?>"><span class="bell-icon" aria-hidden="true">🔔</span><span
                   class="bell-badge" data-notif-badge<?= $nonLues === 0 ? ' hidden' : '' ?>><?= $nonLues > 99 ? '99+' : $nonLues ?></span></a>
                <a class="bell msg-link <?= $currentPage === 'messages' ? 'active' : '' ?>"
                   href="<?= e(url('messages')) ?>"
                   title="<?= e(t('nav.messages')) ?>" aria-label="<?= e(t('nav.messages_unread', ['n' => $msgNonLus])) ?>">💬<?php if ($msgNonLus > 0): ?><span
                   class="bell-badge"><?= $msgNonLus > 99 ? '99+' : $msgNonLus ?></span><?php endif; ?></a>
                <span class="member" title="<?= e($user['prenom'] . ' ' . $user['nom']) ?>">
                    <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['prenom'], 0, 1))) ?></span>
                    <span class="member-name"><?= e($user['prenom']) ?></span>
                </span>
                <form method="post" action="<?= e(url('logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-light btn-sm" type="submit"><?= e(t('auth.logout')) ?></button>
                </form>
            <?php elseif ($devLogin): ?>
                <a class="btn btn-light btn-sm" href="<?= e(url('dev-login')) ?>"><?= e(t('auth.login')) ?></a>
            <?php endif; ?>
            <?php require __DIR__ . '/../../shared/lang_switch.php'; ?>
        </div>
    </div>
</header>
