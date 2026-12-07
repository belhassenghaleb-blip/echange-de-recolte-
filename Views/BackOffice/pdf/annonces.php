<?php
/**
 * Rapport PDF (paysage) des annonces filtrées.
 * @var Models\Annonce[] $annonces  @var array<string, string> $filters  @var string $generatedAt
 */
$labels = ['q' => 'Recherche', 'statut' => 'Statut', 'categorie' => 'Catégorie'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rapport des annonces</title>
<style>
    /* Charte graphique : olive #556b2f, terracotta #c0623b, crème #faf5e8, ligne #e4dcc6 */
    @page { margin: 80px 30px 55px 30px; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 8.5pt; color: #2b2b2b; }
    header { position: fixed; top: -62px; left: 0; right: 0; height: 40px;
             background: #556b2f; color: #fff; padding: 8px 14px; border-radius: 8px; }
    header .brand { font-size: 14pt; font-weight: bold; }
    header .module { font-size: 8.5pt; }
    footer { position: fixed; bottom: -38px; left: 0; right: 0; height: 22px;
             border-top: 2px solid #c0623b; padding-top: 5px; font-size: 8pt; color: #6f6a5d; }
    h1 { color: #556b2f; font-size: 15pt; margin: 0 0 6px 0; }
    .summary { background: #faf5e8; border: 1px solid #e4dcc6; border-radius: 6px; padding: 6px 10px; margin-bottom: 10px; }
    .summary strong { color: #c0623b; }
    table { width: 100%; border-collapse: collapse; }
    thead { display: table-header-group; } /* en-tête du tableau répété sur chaque page */
    th { background: #556b2f; color: #fff; text-align: left; padding: 5px 4px; font-size: 8pt; }
    td { padding: 4px; border-bottom: 1px solid #e4dcc6; vertical-align: top; }
    tr:nth-child(even) td { background: #faf5e8; }
    tr { page-break-inside: avoid; }
    .num { text-align: right; white-space: nowrap; }
    .empty { text-align: center; color: #6f6a5d; padding: 20px; }
</style>
</head>
<body>
<header>
    <div class="brand">Racines de Demain</div>
    <div class="module">Échanges de récoltes – Back Office</div>
</header>

<footer>Racines de Demain – généré le <?= e($generatedAt) ?></footer>

<main>
    <h1>Rapport des annonces</h1>
    <div class="summary">
        <strong>Total : <?= count($annonces) ?> annonce<?= count($annonces) > 1 ? 's' : '' ?></strong>
        &nbsp;·&nbsp; Généré le <?= e($generatedAt) ?>
        &nbsp;·&nbsp; Filtres :
        <?php if (!$filters): ?>
            aucun (toutes les annonces)
        <?php else: ?>
            <?php $parts = []; foreach ($filters as $key => $value) { $parts[] = ($labels[$key] ?? $key) . ' = « ' . $value . ' »'; } ?>
            <?= e(implode(', ', $parts)) ?>
        <?php endif; ?>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th><th>Titre</th><th>Catégorie</th><th>Produit</th><th class="num">Quantité</th>
            <th>Échange souhaité</th><th>Localisation</th><th>Statut</th><th class="num">Signal.</th>
            <th>Auteur</th><th>Date</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$annonces): ?>
            <tr><td colspan="11" class="empty">Aucune annonce ne correspond à ces filtres.</td></tr>
        <?php endif; ?>
        <?php foreach ($annonces as $a): ?>
            <tr>
                <td><?= (int) $a->getIdAnnonce() ?></td>
                <td><?= e($a->getTitre()) ?></td>
                <td><?= e($a->getCategorie()) ?></td>
                <td><?= e($a->getProduit()) ?></td>
                <td class="num"><?= e(qty($a->getQuantite())) ?> <?= e($a->getUnite()) ?></td>
                <td><?= e($a->getEchangeSouhaite()) ?></td>
                <td><?= e($a->getLocalisation()) ?></td>
                <td><?= e($a->getStatut()) ?></td>
                <td class="num"><?= (int) $a->getNbSignalements() ?></td>
                <td><?= e($a->getExtra('auteurNom')) ?></td>
                <td><?= e(date_fr($a->getDatePublication())) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
