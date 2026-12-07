<h1>Gérer les annonces</h1>
<form class="filters" method="get" action="index.php">
    <input type="hidden" name="page" value="admin-annonces">
    <input type="search" name="q" placeholder="Rechercher…" value="<?= e($filters['q']) ?>">
    <select name="statut">
        <option value="">Tous les statuts</option>
        <?php foreach (Models\Annonce::STATUTS as $s): ?>
            <option value="<?= e($s) ?>" <?= $filters['statut'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach (config('categories') as $c): ?>
            <option value="<?= e($c) ?>" <?= $filters['categorie'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Filtrer</button>
    <a class="btn btn-light" href="<?= e(url('admin-annonces')) ?>">Réinitialiser</a>
</form>

<p class="muted"><?= (int) $result['total'] ?> résultat(s)
    <a class="btn btn-light" href="<?= e(url('admin-annonces-csv', $query)) ?>">⬇ Exporter en Excel</a>
    <a class="btn btn-light" href="<?= e(url('admin-annonces-pdf', $query)) ?>">📄 Rapport PDF</a></p>
<div class="table-wrap"><table class="table">
    <thead><tr><th>#</th><th>Annonce</th><th>Auteur</th><th>Catégorie</th><th>Signal.</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($result['items'] as $a): ?>
        <tr>
            <td><?= $a->getIdAnnonce() ?></td>
            <td><a href="<?= e(url('admin-annonce', ['id' => $a->getIdAnnonce()])) ?>"><?= e($a->getTitre()) ?></a></td>
            <td><?= e($a->getExtra('auteurNom')) ?></td>
            <td><?= e($a->getCategorie()) ?></td>
            <td><?= $a->getNbSignalements() ?></td>
            <td>
                <form class="inline" method="post" action="<?= e(url('admin-annonce-status')) ?>">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>"><input type="hidden" name="from" value="list">
                    <select name="statut">
                        <?php foreach (Models\Annonce::STATUTS as $s): ?>
                            <option value="<?= e($s) ?>" <?= $a->getStatut() === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-light btn-sm" type="submit">OK</button>
                </form>
            </td>
            <td>
                <form method="post" action="<?= e(url('admin-annonce-delete')) ?>" data-confirm="Supprimer cette annonce et ses propositions ?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $a->getIdAnnonce() ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>

<?php if ($result['pages'] > 1): ?>
    <nav class="pagination">
        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
            <a class="<?= $i === $result['page'] ? 'active' : '' ?>" href="<?= e(url('admin-annonces', $query + ['p' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
