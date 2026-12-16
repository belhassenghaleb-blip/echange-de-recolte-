
<form class="filters" method="get" action="index.php">
    <input type="hidden" name="page" value="admin-annonces">
    <input type="search" name="q" placeholder="<?= e(t('admin.search')) ?>" value="<?= e($filters['q']) ?>">
    <select name="statut">
        <option value=""><?= e(t('admin.all_statuses')) ?></option>
        <?php foreach (Models\Annonce::STATUTS as $s): ?>
            <option value="<?= e($s) ?>" <?= $filters['statut'] === $s ? 'selected' : '' ?>><?= e(t_value('status', $s)) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="categorie">
        <option value=""><?= e(t('listing.all_categories')) ?></option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= e($c) ?>" <?= $filters['categorie'] === $c ? 'selected' : '' ?>><?= e(t_value('category', $c)) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit"><?= e(t('common.filter')) ?></button>
    <a class="btn btn-light" href="<?= e(url('admin-annonces')) ?>"><?= e(t('common.reset')) ?></a>
</form>

<div class="list-head">
    <p class="muted"><?= e(tn('count.results', (int) $result['total'])) ?></p>
    <div class="actions">
        <a class="btn btn-light" href="<?= e(url('admin-annonces-csv', $query)) ?>"><?= icon('excel') ?> <?= e(t('admin.export_excel')) ?></a>
        <a class="btn btn-light" href="<?= e(url('admin-annonces-pdf', $query)) ?>"><?= icon('pdf') ?> <?= e(t('admin.report_pdf')) ?></a>
    </div>
</div>
<?php if (!$result['items']): ?>
    <section class="panel"><?= empty_state('empty', t('admin.no_listing')) ?></section>
<?php else: ?>
<div class="table-wrap"><table class="table">
    <thead><tr><th>#</th><th><?= e(t('field.listing')) ?></th><th><?= e(t('field.author')) ?></th><th><?= e(t('field.category')) ?></th><th><?= e(t('field.reports_short')) ?></th><th><?= e(t('field.status')) ?></th><th><?= e(t('common.actions')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($result['items'] as $a): ?>
        <tr>
            <td data-label="#"><?= $a->getIdAnnonce() ?></td>
            <td><a href="<?= e(url('admin-annonce', ['id' => $a->getIdAnnonce()])) ?>"><?= e($a->getTitre()) ?></a></td>
            <td data-label="<?= e(t('field.author')) ?>"><?= e($a->getExtra('auteurNom')) ?></td>
            <td data-label="<?= e(t('field.category')) ?>"><?= e(t_value('category', $a->getCategorie())) ?></td>
            <td data-label="<?= e(t('field.reports_short')) ?>"><?= $a->getNbSignalements() ?></td>
            <td data-label="<?= e(t('field.status')) ?>">
                <form class="inline" method="post" action="<?= e(url('admin-annonce-status')) ?>">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>"><input type="hidden" name="from" value="list">
                    <select name="statut" aria-label="<?= e(t('field.status')) ?>">
                        <?php foreach (Models\Annonce::STATUTS as $s): ?>
                            <option value="<?= e($s) ?>" <?= $a->getStatut() === $s ? 'selected' : '' ?>><?= e(t_value('status', $s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-light btn-sm" type="submit"><?= e(t('common.ok')) ?></button>
                </form>
            </td>
            <td>
                <form method="post" action="<?= e(url('admin-annonce-delete')) ?>" data-confirm="<?= e(t('admin.confirm_delete')) ?>">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                    <button class="btn btn-danger btn-sm" type="submit"><?= e(t('common.delete')) ?></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>

<?php if ($result['pages'] > 1): ?>
    <nav class="pagination" aria-label="<?= e(t('admin.pages')) ?>">
        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
            <a class="<?= $i === $result['page'] ? 'active' : '' ?>" href="<?= e(url('admin-annonces', $query + ['p' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
