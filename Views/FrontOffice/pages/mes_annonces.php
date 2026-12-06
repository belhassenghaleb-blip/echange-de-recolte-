<h1>Mes annonces</h1>
<p><a class="btn" href="<?= e(url('annonce-create')) ?>">+ Publier une annonce</a>
    <?php if ($annonces): ?><a class="btn btn-light" href="<?= e(url('mes-annonces-csv')) ?>">⬇ Exporter en Excel</a><?php endif; ?></p>
<?php if (!$annonces): ?>
    <p class="empty">Vous n'avez publié aucune annonce pour l'instant.</p>
<?php else: ?>
<div class="table-wrap"><table class="table">
    <thead><tr><th>Annonce</th><th>Quantité</th><th>Statut</th><th>Propositions en attente</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($annonces as $a): ?>
        <tr>
            <td><a href="<?= e(url('annonce', ['id' => $a->getIdAnnonce()])) ?>"><?= e($a->getTitre()) ?></a></td>
            <td><?= e(qty($a->getQuantite())) ?> <?= e($a->getUnite()) ?></td>
            <td><?= status_badge($a->getStatut()) ?></td>
            <td><?= (int) $a->getExtra('nbEnAttente', 0) ?></td>
            <td class="actions">
                <?php if ($a->isActive()): ?><a class="btn btn-sm" href="<?= e(url('annonce-edit', ['id' => $a->getIdAnnonce()])) ?>">Modifier</a><?php endif; ?>
                <form method="post" action="<?= e(url('annonce-delete')) ?>" data-confirm="Supprimer définitivement cette annonce ?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
