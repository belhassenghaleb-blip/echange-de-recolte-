<?php
/** @var string $mode  @var ?Models\Annonce $annonce  @var array $values  @var array $errors */
$v = fn(string $k, string $d = '') => $values[$k] ?? $d;
$action = $mode === 'edit' ? url('annonce-edit', ['id' => $annonce->getIdAnnonce()]) : url('annonce-create');
$err = fn(string $k) => isset($errors[$k]) ? '<small class="error">' . e($errors[$k]) . '</small>' : '';
?>
<a class="back" href="<?= e(url($mode === 'edit' ? 'mes-annonces' : 'annonces')) ?>">← Retour</a>
<h1><?= $mode === 'edit' ? 'Modifier mon annonce' : 'Publier une annonce' ?></h1>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" class="form panel" id="annonce-form" novalidate>
    <?= csrf_field() ?>
    <label>Titre
        <input type="text" name="titre" required minlength="3" maxlength="100" data-label="Le titre" value="<?= e($v('titre')) ?>"><?= $err('titre') ?>
    </label>
    <div class="row">
        <label>Catégorie
            <select name="categorie" required data-label="La catégorie">
                <?php foreach (config('categories') as $c): ?>
                    <option value="<?= e($c) ?>" <?= $v('categorie') === $c ? 'selected' : '' ?>><?= e(ucfirst($c)) ?></option>
                <?php endforeach; ?>
            </select><?= $err('categorie') ?>
        </label>
        <label>Produit
            <input type="text" name="produit" required minlength="2" maxlength="60" data-label="Le produit" value="<?= e($v('produit')) ?>"><?= $err('produit') ?>
        </label>
    </div>
    <label>Description
        <textarea name="description" rows="5" required minlength="10" maxlength="1000" data-label="La description"><?= e($v('description')) ?></textarea><?= $err('description') ?>
    </label>
    <div class="row">
        <label>Quantité
            <input type="number" name="quantite" step="0.01" min="0.01" max="100000" required data-label="La quantité" value="<?= e($v('quantite')) ?>"><?= $err('quantite') ?>
        </label>
        <label>Unité
            <select name="unite" required data-label="L'unité">
                <?php foreach (config('units') as $u): ?>
                    <option value="<?= e($u) ?>" <?= $v('unite', 'kg') === $u ? 'selected' : '' ?>><?= e($u) ?></option>
                <?php endforeach; ?>
            </select><?= $err('unite') ?>
        </label>
    </div>
    <label>Échange souhaité
        <input type="text" name="echangeSouhaite" required minlength="3" maxlength="150" data-label="L'échange souhaité" value="<?= e($v('echangeSouhaite')) ?>"><?= $err('echangeSouhaite') ?>
    </label>
    <label>Localisation
        <input type="text" name="localisation" required minlength="2" maxlength="80" data-label="La localisation" value="<?= e($v('localisation')) ?>"><?= $err('localisation') ?>
    </label>
    <label>Photo (JPG, PNG, WebP – 2 Mo max)
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><?= $err('photo') ?>
    </label>
    <button class="btn" type="submit"><?= $mode === 'edit' ? 'Enregistrer' : 'Publier' ?></button>
</form>
