<?php /** @var array $result */ ?>
<section class="hero">
    <h1>Échanges de récoltes</h1>
    <p>Graines, fruits, légumes et herbes de chez nous : échangez vos surplus entre membres.</p>
    <a class="btn" href="<?= e(url('annonce-create')) ?>">+ Publier une annonce</a>
</section>

<form class="filters" method="get" action="index.php">
    <input type="hidden" name="page" value="annonces">
    <input type="search" name="q" placeholder="Rechercher un produit…" value="<?= e($filters['q']) ?>">
    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach (config('categories') as $c): ?>
            <option value="<?= e($c) ?>" <?= $filters['categorie'] === $c ? 'selected' : '' ?>><?= e(ucfirst($c)) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="localisation" placeholder="Ville / région" value="<?= e($filters['localisation']) ?>">
    <button class="btn" type="submit">Filtrer</button>
    <a class="btn btn-light" href="<?= e(url('annonces')) ?>">Réinitialiser</a>
</form>

<?php if ($suggestions): ?>
    <section class="suggestions">
        <h2>✨ Suggestions pour vous</h2>
        <div class="grid">
            <?php foreach ($suggestions as $a): require __DIR__ . '/../partials/card.php'; endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<h2><?= (int) $result['total'] ?> annonce<?= $result['total'] > 1 ? 's' : '' ?></h2>
<?php if (!$result['items']): ?>
    <p class="empty">Aucune annonce ne correspond à votre recherche.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($result['items'] as $a): require __DIR__ . '/../partials/card.php'; endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($result['pages'] > 1): ?>
    <nav class="pagination">
        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
            <a class="<?= $i === $result['page'] ? 'active' : '' ?>" href="<?= e(url('annonces', $query + ['p' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
