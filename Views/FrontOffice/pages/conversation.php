<?php
/** @var Models\Conversation $conversation */
/** @var Models\Message[] $messages */
$moi = \Controllers\Auth::id();
$jeSuisVendeur = (int) $conversation->getExtra('idVendeur') === $moi;
$autre = $conversation->getExtra($jeSuisVendeur ? 'membreNom' : 'vendeurNom');
// Une annonce signalée est cachée : pas de lien pour l'acheteur (il aurait une page 404).
$lienAnnonce = $jeSuisVendeur || $conversation->getExtra('statutAnnonce') !== 'signalée';
?>
<a class="back" href="<?= e(url('messages')) ?>">← Retour à mes messages</a>

<h1>Conversation avec <?= e($autre) ?></h1>
<p class="muted">À propos de :
    <?php if ($lienAnnonce): ?>
        <a href="<?= e(url('annonce', ['id' => $conversation->getIdAnnonce()])) ?>"><?= e($conversation->getExtra('titreAnnonce')) ?></a>
    <?php else: ?>
        <strong><?= e($conversation->getExtra('titreAnnonce')) ?></strong>
    <?php endif; ?>
</p>

<section class="panel">
    <?php if (!$messages): ?>
        <p class="muted">Aucun message pour le moment. Écrivez le premier !</p>
    <?php else: ?>
        <ul class="chat">
            <?php foreach ($messages as $m): ?>
                <li class="chat-msg<?= $m->getIdExpediteur() === $moi ? ' mine' : '' ?>">
                    <div class="chat-text"><?= nl2br(e($m->getContenu())) ?></div>
                    <small class="muted"><?= $m->getIdExpediteur() === $moi ? 'Vous' : e($autre) ?> · <?= e(datetime_fr($m->getDateEnvoi())) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= e(url('message-send')) ?>" class="form" id="message-form" novalidate>
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $conversation->getIdConversation() ?>">
        <label>Votre message
            <textarea name="message" rows="3" required maxlength="1000" data-label="Le message"><?= e($brouillon) ?></textarea>
        </label>
        <button class="btn" type="submit">Envoyer</button>
    </form>
</section>
