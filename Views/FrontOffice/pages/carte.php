<?php
/** @var array<int, array{lieu: string, nb: int}> $lieux  @var string $selected */
$mapTitle = 'Carte Google Maps : ' . ($selected !== '' ? $selected : 'Tunisie');
?>
<h1>Carte des annonces</h1>
<p class="muted">Les localisations où des membres proposent des récoltes. Cliquez sur une ville pour la voir sur la carte.</p>

<div class="map-layout">
    <aside class="panel map-list">
        <h2>Localisations</h2>
        <?php if (!$lieux): ?>
            <p class="muted">Aucune annonce active pour le moment.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($lieux as $l): ?>
                    <?php $isSelected = $l['lieu'] === $selected; ?>
                    <li>
                        <a class="map-place<?= $isSelected ? ' active' : '' ?>"<?= $isSelected ? ' aria-current="true"' : '' ?>
                           href="<?= e(url('carte', ['lieu' => $l['lieu']])) ?>"
                           data-lieu="<?= e($l['lieu']) ?>"
                           data-embed="<?= e(maps_embed_url($l['lieu'])) ?>"
                           data-annonces="<?= e(url('annonces', ['localisation' => $l['lieu']])) ?>">
                            📍 <?= e($l['lieu']) ?> — <?= (int) $l['nb'] ?> annonce<?= $l['nb'] > 1 ? 's' : '' ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <section class="panel map-main">
        <iframe id="map-frame" class="map-frame map-frame-lg"
                src="<?= e(maps_embed_url($selected, $selected !== '' ? 11 : 6)) ?>"
                title="<?= e($mapTitle) ?>" referrerpolicy="no-referrer"></iframe>
        <?php if ($selected !== ''): ?>
            <p><a id="map-annonces" class="btn" href="<?= e(url('annonces', ['localisation' => $selected])) ?>">Voir les annonces de <span id="map-lieu"><?= e($selected) ?></span></a></p>
        <?php endif; ?>
    </section>
</div>
