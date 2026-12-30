<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\Chatbot;
use Controllers\Controller;

/** Chatbot du Front Office : reçoit une question en AJAX et renvoie la réponse en JSON. */
final class ChatbotController extends Controller
{
    private const MAX_LONGUEUR = 500;    // caractères par question
    private const MAX_PAR_MINUTE = 5;    // questions par minute et par session
    private const MAX_HISTORIQUE = 10;   // messages gardés en session (questions + réponses)

    /** POST index.php?page=chatbot : message + csrf => {"ok":true,"reply":"…"} ou {"ok":false,"error":"…"} */
    public function send(): void
    {
        $this->requirePost();   // POST obligatoire + vérification du jeton CSRF

        if (!Chatbot::isEnabled()) {
            $this->json(['ok' => false, 'error' => t('chatbot.unavailable')], 503);
        }

        $message = $_POST['message'] ?? null;
        // Texte qui n'est pas de l'UTF-8 valide = refusé comme une question vide (sinon json_encode échoue).
        $message = is_string($message) && mb_check_encoding($message, 'UTF-8') ? trim($message) : '';
        if ($message === '') {
            $this->json(['ok' => false, 'error' => t('chatbot.empty')], 422);
        }
        if (mb_strlen($message) > self::MAX_LONGUEUR) {
            $this->json(['ok' => false, 'error' => t('chatbot.too_long', ['max' => self::MAX_LONGUEUR])], 422);
        }

        // Limite par minute : on garde l'heure des questions de la dernière minute.
        $maintenant = time();
        $envois = array_filter(
            $_SESSION['chatbot_envois'] ?? [],
            fn($heure) => is_int($heure) && $heure > $maintenant - 60
        );
        if (count($envois) >= self::MAX_PAR_MINUTE) {
            $this->json(['ok' => false, 'error' => t('chatbot.limit')], 429);
        }
        $envois[] = $maintenant;
        $_SESSION['chatbot_envois'] = array_values($envois);

        $historique = $_SESSION['chatbot'] ?? [];
        $historique[] = ['role' => 'user', 'text' => $message];

        // Libère la session pendant l'attente : sinon les autres pages du même visiteur restent bloquées.
        session_write_close();
        $reponse = Chatbot::ask($historique, lang());
        session_start();

        if ($reponse === null) {
            $this->json(['ok' => false, 'error' => t('chatbot.error')], 502);
        }

        // Relit l'historique (il a pu être effacé pendant l'attente), ajoute l'échange, garde les 10 derniers.
        $historique = $_SESSION['chatbot'] ?? [];
        $historique[] = ['role' => 'user', 'text' => $message];
        $historique[] = ['role' => 'model', 'text' => $reponse];
        $_SESSION['chatbot'] = array_slice($historique, -self::MAX_HISTORIQUE);

        $this->json(['ok' => true, 'reply' => $reponse]);
    }

    /** POST index.php?page=chatbot-clear : efface la conversation gardée en session. */
    public function clear(): void
    {
        $this->requirePost();
        unset($_SESSION['chatbot']);
        $this->json(['ok' => true]);
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
