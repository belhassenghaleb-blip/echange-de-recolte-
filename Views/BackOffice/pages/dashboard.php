<h1>Tableau de bord</h1>
<div class="stats">
    <div class="stat"><strong><?= $stats['total'] ?></strong>annonces</div>
    <div class="stat"><strong><?= $stats['actives'] ?></strong>actives</div>
    <div class="stat"><strong><?= $stats['echangees'] ?></strong>échangées</div>
    <div class="stat warn"><strong><?= $stats['signalees'] ?></strong>signalées</div>
    <div class="stat"><strong><?= $stats['propositions'] ?></strong>propositions</div>
    <div class="stat"><strong><?= $stats['membres'] ?></strong>membres</div>
</div>

<section class="panel">
    <h2>Annonces à modérer</h2>
    <?php if (!$moderation): ?>
        <p class="muted">Aucune annonce signalée. 🎉</p>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Annonce</th><th>Auteur</th><th>Signalements</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($moderation as $a): ?>
            <tr>
                <td><a href="<?= e(url('admin-annonce', ['id' => $a->getIdAnnonce()])) ?>"><?= e($a->getTitre()) ?></a></td>
                <td><?= e($a->getExtra('auteurNom')) ?></td>
                <td><?= $a->getNbSignalements() ?></td>
                <td class="actions">
                    <form method="post" action="<?= e(url('admin-annonce-status')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                        <input type="hidden" name="statut" value="active"><input type="hidden" name="from" value="list">
                        <button class="btn btn-light btn-sm" type="submit">Réactiver</button>
                    </form>
                    <form method="post" action="<?= e(url('admin-annonce-delete')) ?>" data-confirm="Supprimer cette annonce signalée ?">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Produits les plus publiés</h2>
    <?php if (!$topProducts): ?>
        <p class="muted">Pas encore de données.</p>
    <?php else: ?>
        <ol><?php foreach ($topProducts as $p): ?><li><?= e($p['produit']) ?> — <?= (int) $p['nb'] ?> annonce(s)</li><?php endforeach; ?></ol>
    <?php endif; ?>
</section>
