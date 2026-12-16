
<div class="stats">
    <div class="stat"><strong><?= $stats['total'] ?></strong><?= e(t('admin.stat_listings')) ?></div>
    <div class="stat"><strong><?= $stats['actives'] ?></strong><?= e(t('admin.stat_active')) ?></div>
    <div class="stat"><strong><?= $stats['echangees'] ?></strong><?= e(t('admin.stat_exchanged')) ?></div>
    <div class="stat warn"><strong><?= $stats['signalees'] ?></strong><?= e(t('admin.stat_reported')) ?></div>
    <div class="stat"><strong><?= $stats['propositions'] ?></strong><?= e(t('admin.stat_proposals')) ?></div>
    <div class="stat"><strong><?= $stats['membres'] ?></strong><?= e(t('admin.stat_members')) ?></div>
</div>

<section class="panel">
    <h2><?= e(t('admin.moderate')) ?></h2>
    <?php if (!$moderation): ?>
        <?= empty_state('check', t('admin.none_reported')) ?>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
        <thead><tr><th><?= e(t('field.listing')) ?></th><th><?= e(t('field.author')) ?></th><th><?= e(t('field.reports')) ?></th><th><?= e(t('common.actions')) ?></th></tr></thead>
        <tbody>
        <?php foreach ($moderation as $a): ?>
            <tr>
                <td><a href="<?= e(url('admin-annonce', ['id' => $a->getIdAnnonce()])) ?>"><?= e($a->getTitre()) ?></a></td>
                <td data-label="<?= e(t('field.author')) ?>"><?= e($a->getExtra('auteurNom')) ?></td>
                <td data-label="<?= e(t('field.reports')) ?>"><?= $a->getNbSignalements() ?></td>
                <td class="actions">
                    <form method="post" action="<?= e(url('admin-annonce-status')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                        <input type="hidden" name="statut" value="active"><input type="hidden" name="from" value="dashboard">
                        <button class="btn btn-light btn-sm" type="submit"><?= e(t('admin.reactivate')) ?></button>
                    </form>
                    <form method="post" action="<?= e(url('admin-annonce-delete')) ?>" data-confirm="<?= e(t('admin.confirm_delete_reported')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="from" value="dashboard"><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                        <button class="btn btn-danger btn-sm" type="submit"><?= e(t('common.delete')) ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>

<section class="panel">
    <h2><?= e(t('admin.top_products')) ?></h2>
    <?php if (!$topProducts): ?>
        <?= empty_state('empty', t('admin.no_data')) ?>
    <?php else: ?>
        <ol><?php foreach ($topProducts as $p): ?><li><?= e($p['produit']) ?> — <?= e(tn('count.listings', (int) $p['nb'])) ?></li><?php endforeach; ?></ol>
    <?php endif; ?>
</section>
