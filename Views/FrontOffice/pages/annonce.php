<?php
/** @var Models\Annonce $annonce */
$id = $annonce->getIdAnnonce();
$user = current_user();
?>
<a class="back" href="<?= e(url('annonces')) ?>">← Retour aux annonces</a>

<article class="detail">
    <div class="detail-img">
        <?php if ($annonce->getPhoto() !== ''): ?>
            <img src="<?= e(photo_url($annonce->getPhoto())) ?>" alt="<?= e($annonce->getTitre()) ?>">
        <?php else: ?>
            <span class="placeholder big"><?= category_icon($annonce->getCategorie()) ?></span>
        <?php endif; ?>
    </div>
    <div class="detail-info">
        <div><span class="tag"><?= e($annonce->getCategorie()) ?></span> <?= status_badge($annonce->getStatut()) ?></div>
        <h1><?= e($annonce->getTitre()) ?></h1>
        <p class="muted">Publiée le <?= e(date_fr($annonce->getDatePublication())) ?> par <strong><?= e($annonce->getExtra('auteurNom')) ?></strong></p>
        <p><?= nl2br(e($annonce->getDescription())) ?></p>
        <ul class="facts">
            <li><strong>Produit :</strong> <?= e($annonce->getProduit()) ?></li>
            <li><strong>Quantité :</strong> <?= e(qty($annonce->getQuantite())) ?> <?= e($annonce->getUnite()) ?></li>
            <li><strong>Échange souhaité :</strong> <?= e($annonce->getEchangeSouhaite()) ?></li>
            <li><strong>Localisation :</strong> <a class="map-link" href="<?= e(maps_url($annonce->getLocalisation())) ?>" target="_blank" rel="noopener noreferrer" title="Voir sur Google Maps">📍 <?= e($annonce->getLocalisation()) ?></a></li>
        </ul>

        <div class="actions">
            <?php if ($user && !$isOwner && $annonce->isActive()): ?>
                <form method="post" action="<?= e(url('conversation-contact')) ?>">
                    <?= csrf_field() ?><input type="hidden" name="idAnnonce" value="<?= $id ?>">
                    <button class="btn" type="submit">💬 Contacter le vendeur</button>
                </form>
            <?php endif; ?>
            <a class="btn btn-light" href="<?= e(url('annonce-pdf', ['id' => $id])) ?>">📄 Télécharger en PDF</a>
            <?php if ($isOwner): ?>
                <?php if ($annonce->isActive()): ?>
                    <a class="btn" href="<?= e(url('annonce-edit', ['id' => $id])) ?>">Modifier</a>
                <?php endif; ?>
                <form method="post" action="<?= e(url('annonce-delete')) ?>" data-confirm="Supprimer définitivement cette annonce ?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                    <button class="btn btn-danger" type="submit">Supprimer</button>
                </form>
            <?php elseif ($user && !$hasReported): ?>
                <form method="post" action="<?= e(url('annonce-report')) ?>" data-confirm="Signaler cette annonce aux modérateurs ?">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
                    <button class="btn btn-light" type="submit">⚑ Signaler</button>
                </form>
            <?php elseif ($user && $hasReported): ?>
                <span class="muted">Vous avez signalé cette annonce.</span>
            <?php endif; ?>
        </div>
    </div>
</article>

<section class="panel">
    <h2>Localisation</h2>
    <iframe class="map-frame" src="<?= e(maps_embed_url($annonce->getLocalisation())) ?>"
            title="<?= e('Carte Google Maps : ' . $annonce->getLocalisation()) ?>"
            loading="lazy" referrerpolicy="no-referrer"></iframe>
</section>

<?php if (!$isOwner && $annonce->isActive()): ?>
    <section class="panel">
        <h2>Faire une proposition</h2>
        <?php if (!$user): ?>
            <p><a href="<?= e(url('dev-login')) ?>">Connectez-vous</a> pour proposer un échange.</p>
        <?php elseif ($hasPending): ?>
            <p class="muted">Vous avez déjà une proposition en attente sur cette annonce.</p>
        <?php else: ?>
            <form method="post" action="<?= e(url('proposition-create')) ?>" class="form" id="proposition-form" novalidate>
                <?= csrf_field() ?><input type="hidden" name="idAnnonce" value="<?= $id ?>">
                <label>Votre offre
                    <input type="text" name="offre" required minlength="3" maxlength="150" data-label="Votre offre" placeholder="Ex. : 2 kg de grenades">
                </label>
                <label>Message (facultatif)
                    <textarea name="message" rows="3" maxlength="500" data-label="Le message"></textarea>
                </label>
                <button class="btn" type="submit">Envoyer la proposition</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php if ($propositions): ?>
    <section class="panel">
        <h2><?= $isOwner ? 'Propositions reçues' : 'Votre proposition' ?></h2>
        <?php foreach ($propositions as $p): ?>
            <div class="proposal">
                <div>
                    <strong><?= e($p->getExtra('auteurNom')) ?></strong> (<?= e($p->getExtra('auteurVille')) ?>)
                    <?= status_badge($p->getStatut()) ?>
                    <p>🔄 <?= e($p->getOffre()) ?></p>
                    <?php if ($p->getMessage() !== ''): ?><p class="muted">« <?= e($p->getMessage()) ?> »</p><?php endif; ?>
                    <small class="muted"><?= e(date_fr($p->getDateProposition())) ?></small>
                </div>
                <?php if ($isOwner && $p->isPending()): ?>
                    <div class="actions">
                        <form method="post" action="<?= e(url('proposition-answer')) ?>" data-confirm="Accepter cette proposition ? Les autres seront refusées.">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p->getIdProposition() ?>">
                            <input type="hidden" name="action" value="accept">
                            <button class="btn btn-sm" type="submit">Accepter</button>
                        </form>
                        <form method="post" action="<?= e(url('proposition-answer')) ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p->getIdProposition() ?>">
                            <input type="hidden" name="action" value="refuse">
                            <button class="btn btn-light btn-sm" type="submit">Refuser</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
