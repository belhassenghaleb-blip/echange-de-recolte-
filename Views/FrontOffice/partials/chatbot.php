<?php
/**
 * Widget du chatbot : bouton flottant + fenêtre. Inclus dans toutes les pages du Front Office (layout.php).
 * Variables fournies par Controller::render() :
 * @var bool  $chatbotActif      la clé d'API est définie
 * @var array $chatbotHistorique messages gardés en session : [['role' => 'user'|'model', 'text' => '…'], …]
 */
$suggestions = ['chatbot.suggest_publish', 'chatbot.suggest_exchange', 'chatbot.suggest_seeds'];
?>
<div id="chatbot" class="chatbot"
     data-url="<?= e(url('chatbot')) ?>"
     data-clear-url="<?= e(url('chatbot-clear')) ?>"
     data-error="<?= e(t('chatbot.error')) ?>"
     data-links-label="<?= e(t('chatbot.links')) ?>">

    <button type="button" class="chatbot-toggle" aria-expanded="false" aria-controls="chatbot-panel">
        <span aria-hidden="true">💬</span> <?= e(t('chatbot.open')) ?>
    </button>

    <section id="chatbot-panel" class="chatbot-panel" role="dialog" aria-labelledby="chatbot-title" hidden>
        <div class="chatbot-head">
            <h2 id="chatbot-title"><?= e(t('chatbot.title')) ?></h2>
            <button type="button" class="chatbot-close" aria-label="<?= e(t('chatbot.close')) ?>">✕</button>
        </div>

        <!-- aria-live : les lecteurs d'écran annoncent les nouvelles réponses -->
        <div class="chatbot-messages" aria-live="polite">
            <p class="chatbot-msg bot accueil"><?= e(t('chatbot.welcome')) ?></p>
            <!-- questions rapides : un clic envoie la question comme si elle était tapée -->
            <div class="chatbot-suggestions">
                <?php foreach ($suggestions as $cle): ?>
                    <button type="button" class="chatbot-suggestion" data-question="<?= e(t($cle)) ?>"<?= $chatbotActif ? '' : ' disabled' ?>><?= e(t($cle)) ?></button>
                <?php endforeach; ?>
            </div>
            <?php foreach ($chatbotHistorique as $msg): ?>
                <?php if (!is_array($msg) || !isset($msg['role'], $msg['text'])) { continue; } ?>
                <p class="chatbot-msg <?= $msg['role'] === 'user' ? 'user' : 'bot' ?>"><?= e((string) $msg['text']) ?></p>
                <?php if (!empty($msg['liens']) && is_array($msg['liens'])): ?>
                    <!-- liens vers les annonces citées : titre + url construits par le serveur (ChatbotController) -->
                    <ul class="chatbot-liens" aria-label="<?= e(t('chatbot.links')) ?>">
                        <?php foreach ($msg['liens'] as $lien): ?>
                            <li><a href="<?= e((string) $lien['url']) ?>"><?= e((string) $lien['titre']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (!$chatbotActif): ?>
                <p class="chatbot-msg bot erreur accueil"><?= e(t('chatbot.unavailable')) ?></p>
            <?php endif; ?>
        </div>

        <p class="chatbot-privacy"><?= e(t('chatbot.privacy')) ?></p>

        <form class="chatbot-form" method="post" action="<?= e(url('chatbot')) ?>">
            <?= csrf_field() ?>
            <label for="chatbot-input" class="sr-only"><?= e(t('chatbot.label')) ?></label>
            <textarea id="chatbot-input" name="message" rows="2" maxlength="500"
                      placeholder="<?= e(t('chatbot.placeholder')) ?>"<?= $chatbotActif ? '' : ' disabled' ?>></textarea>
            <div class="chatbot-actions">
                <button type="button" class="btn btn-light btn-sm chatbot-clear"<?= $chatbotActif ? '' : ' disabled' ?>><?= e(t('chatbot.clear')) ?></button>
                <button type="submit" class="btn btn-sm chatbot-send"<?= $chatbotActif ? '' : ' disabled' ?>><?= e(t('chatbot.send')) ?></button>
            </div>
        </form>
    </section>
</div>
