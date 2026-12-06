<?php /** @var Models\Annonce $annonce */ ?>
<p><a href="<?= e(url('admin-annonces')) ?>">← Retour à la liste</a></p>
<h1><?= e($annonce->getTitre()) ?> <?= status_badge($annonce->getStatut()) ?></h1>

<section class="panel">
    <?php if ($annonce->getPhoto() !== ''): ?><img class="thumb" src="<?= e(photo_url($annonce->getPhoto())) ?>" alt=""><?php endif; ?>
    <p><?= nl2br(e($annonce->getDescription())) ?></p>
    <ul class="facts">
        <li><strong>Auteur :</strong> <?= e($annonce->getExtra('auteurNom')) ?> (<?= e($annonce->getExtra('auteurVille')) ?>)</li>
        <li><strong>Catégorie / produit :</strong> <?= e($annonce->getCategorie()) ?> / <?= e($annonce->getProduit()) ?></li>
        <li><strong>Quantité :</strong> <?= e(qty($annonce->getQuantite())) ?> <?= e($annonce->getUnite()) ?></li>
        <li><strong>Échange souhaité :</strong> <?= e($annonce->getEchangeSouhaite()) ?></li>
        <li><strong>Localisation :</strong> <a class="map-link" href="<?= e(maps_url($annonce->getLocalisation())) ?>" target="_blank" rel="noopener noreferrer" title="Voir sur Google Maps">📍 <?= e($annonce->getLocalisation()) ?></a></li>
        <li><strong>Publiée le :</strong> <?= e(date_fr($annonce->getDatePublication())) ?></li>
        <li><strong>Signalements :</strong> <?= $annonce->getNbSignalements() ?></li>
    </ul>
    <div class="actions">
        <form class="inline" method="post" action="<?= e(url('admin-annonce-status')) ?>">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $annonce->getIdAnnonce() ?>"><input type="hidden" name="from" value="detail">
            <select name="statut">
                <?php foreach (Models\Annonce::STATUTS as $s): ?>
                    <option value="<?= e($s) ?>" <?= $annonce->getStatut() === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn" type="submit">Changer le statut</button>
        </form>
        <form method="post" action="<?= e(url('admin-annonce-delete')) ?>" data-confirm="Supprimer cette annonce et ses propositions ?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $annonce->getIdAnnonce() ?>">
            <button class="btn btn-danger" type="submit">Supprimer</button>
        </form>
        <a class="btn btn-light" href="<?= e(url('annonce-pdf', ['id' => $annonce->getIdAnnonce()])) ?>">📄 Télécharger en PDF</a>
    </div>
</section>

<section class="panel">
    <h2>Localisation</h2>
    <iframe class="map-frame" src="<?= e(maps_embed_url($annonce->getLocalisation())) ?>"
            title="<?= e('Carte Google Maps : ' . $annonce->getLocalisation()) ?>"
            loading="lazy" referrerpolicy="no-referrer"></iframe>
</section>

<section class="panel">
    <h2>Propositions (<?= count($propositions) ?>)</h2>
    <?php if (!$propositions): ?>
        <p class="muted">Aucune proposition.</p>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Membre</th><th>Offre</th><th>Message</th><th>Date</th><th>Statut</th></tr></thead>
        <tbody>
        <?php foreach ($propositions as $p): ?>
            <tr>
                <td><?= e($p->getExtra('auteurNom')) ?></td>
                <td><?= e($p->getOffre()) ?></td>
                <td><?= e($p->getMessage()) ?></td>
                <td><?= e(date_fr($p->getDateProposition())) ?></td>
                <td><?= status_badge($p->getStatut()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
