<h1>Connexion (démonstration)</h1>
<p class="muted">En attendant le login du Module 1, choisissez un compte de démonstration.</p>
<div class="grid">
<?php foreach ($users as $u): ?>
    <form method="post" action="<?= e(url('dev-login')) ?>" class="card card-body">
        <?= csrf_field() ?><input type="hidden" name="idUtilisateur" value="<?= $u->getIdUtilisateur() ?>">
        <h3><?= e($u->getNomComplet()) ?></h3>
        <p class="muted"><?= e($u->getVille()) ?> · <?= $u->isAdmin() ? '<span class="badge badge-info">admin</span>' : 'membre' ?></p>
        <button class="btn" type="submit">Se connecter</button>
    </form>
<?php endforeach; ?>
</div>
