<?php $user = current_user(); $currentPage = $currentPage ?? ''; ?>
<aside class="sidebar">
    <span class="brand">🌾 Administration</span>
    <a class="<?= $currentPage === 'admin' ? 'active' : '' ?>" href="<?= e(url('admin')) ?>">📊 Tableau de bord</a>
    <a class="<?= $currentPage === 'admin-annonces' ? 'active' : '' ?>" href="<?= e(url('admin-annonces')) ?>">📋 Annonces</a>
    <a href="<?= e(url('annonces')) ?>">↗ Voir le site</a>
    <p class="who">Connecté : <?= e(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?></p>
    <form method="post" action="<?= e(url('logout')) ?>">
        <?= csrf_field() ?>
        <button class="btn btn-light btn-sm" type="submit">Déconnexion</button>
    </form>
</aside>
