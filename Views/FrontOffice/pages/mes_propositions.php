<h1>Mes propositions</h1>
<?php if (!$propositions): ?>
    <p class="empty">Vous n'avez fait aucune proposition. <a href="<?= e(url('annonces')) ?>">Parcourir les annonces</a></p>
<?php else: ?>
<div class="table-wrap"><table class="table">
    <thead><tr><th>Annonce</th><th>Mon offre</th><th>Statut</th><th>Date</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($propositions as $p): ?>
        <tr>
            <td><a href="<?= e(url('annonce', ['id' => $p->getIdAnnonce()])) ?>"><?= e($p->getExtra('annonceTitre')) ?></a></td>
            <td><?= e($p->getOffre()) ?></td>
            <td><?= status_badge($p->getStatut()) ?></td>
            <td><?= e(date_fr($p->getDateProposition())) ?></td>
            <td>
                <?php if ($p->isPending()): ?>
                    <form method="post" action="<?= e(url('proposition-cancel')) ?>" data-confirm="Retirer cette proposition ?">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p->getIdProposition() ?>">
                        <button class="btn btn-light btn-sm" type="submit">Retirer</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
