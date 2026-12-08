<?php $user = current_user(); $currentPage = $currentPage ?? ''; ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('annonces')) ?>">🌾 Racines de Demain</a>
        <nav class="nav">
            <a class="<?= $currentPage === 'annonces' ? 'active' : '' ?>" href="<?= e(url('annonces')) ?>">Annonces</a>
            <a class="<?= $currentPage === 'carte' ? 'active' : '' ?>" href="<?= e(url('carte')) ?>">Carte</a>
            <a class="<?= $currentPage === 'annonce-create' ? 'active' : '' ?>" href="<?= e(url('annonce-create')) ?>">Publier</a>
            <?php if ($user): ?>
                <a class="<?= $currentPage === 'mes-annonces' ? 'active' : '' ?>" href="<?= e(url('mes-annonces')) ?>">Mes annonces</a>
                <a class="<?= $currentPage === 'mes-propositions' ? 'active' : '' ?>" href="<?= e(url('mes-propositions')) ?>">Mes propositions</a>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <a href="<?= e(url('admin')) ?>">Administration</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
        <div class="user-box">
            <?php if ($user): ?>
                <?php $nonLues = notifications_non_lues(); ?>
                <a class="bell <?= $currentPage === 'notifications' ? 'active' : '' ?>"
                   href="<?= e(url('notifications')) ?>"
                   data-count-url="<?= e(url('notifications-count')) ?>"
                   title="Notifications" aria-label="Notifications : <?= $nonLues ?> non lue(s)">🔔<span
                   class="bell-badge" data-notif-badge<?= $nonLues === 0 ? ' hidden' : '' ?>><?= $nonLues > 99 ? '99+' : $nonLues ?></span></a>
                <?php $msgNonLus = messages_non_lus(); ?>
                <a class="bell msg-link <?= $currentPage === 'messages' ? 'active' : '' ?>"
                   href="<?= e(url('messages')) ?>"
                   aria-label="Messages : <?= $msgNonLus ?> non lu(s)">💬 Messages<?php if ($msgNonLus > 0): ?><span
                   class="bell-badge"><?= $msgNonLus > 99 ? '99+' : $msgNonLus ?></span><?php endif; ?></a>
                <span>👤<?= e($user['prenom'] . ' ' . $user['nom']) ?></span>
                <form method="post" action="<?= e(url('logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-light btn-sm" type="submit">Déconnexion</button>
                </form>
            <?php elseif (config('dev_login')): ?>
                <a class="btn btn-light btn-sm" href="<?= e(url('dev-login')) ?>">Connexion</a>
            <?php endif; ?>
        </div>
    </div>
</header>
