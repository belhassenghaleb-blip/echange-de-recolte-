<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\AnnonceCRUD;
use Controllers\Chatbot;
use Controllers\Controller;

/** Chatbot du Front Office : reçoit une question en AJAX et renvoie la réponse en JSON. */
final class ChatbotController extends Controller
{
    private const MAX_LONGUEUR = 500;    // caractères par question
    private const MAX_PAR_MINUTE = 5;    // questions par minute et par session
    private const MAX_HISTORIQUE = 10;   // messages gardés en session (questions + réponses)
    private const MAX_ANNONCES = 5;      // annonces envoyées au modèle et affichées en liens
    private const MAX_MOTS = 6;          // mots de la question cherchés dans les annonces

    /** Mots trop courants pour chercher une annonce (fr, en, ar), y compris les mots du site lui-même. */
    private const MOTS_VIDES = [
        'les', 'des', 'une', 'est', 'pour', 'avec', 'dans', 'sur', 'que', 'qui', 'quoi', 'quel', 'quelle',
        'quels', 'quelles', 'comment', 'combien', 'quand', 'mes', 'mon', 'vos', 'votre', 'nos', 'notre',
        'ces', 'cet', 'cette', 'aux', 'par', 'pas', 'plus', 'très', 'bien', 'faire', 'peux', 'peut', 'veux',
        'voudrais', 'cherche', 'chercher', 'trouver', 'avoir', 'sont', 'ont', 'bonjour', 'merci', 'salut', 'vous', 'avez', 'besoin',
        'annonce', 'annonces', 'échange', 'échanges', 'échanger', 'proposer', 'proposition', 'publier', 'site',
        'conserver', 'garder', 'semer', 'planter', 'graine', 'graines', 'récolte', 'récoltes', 'disponible',
        'the', 'and', 'for', 'with', 'how', 'what', 'where', 'when', 'are', 'there', 'any', 'have', 'find',
        'looking', 'want', 'can', 'listing', 'listings', 'exchange', 'hello', 'store', 'seed', 'seeds',
        'كيف', 'هل', 'عن', 'في', 'من', 'على', 'إلى', 'أبحث', 'ابحث', 'يوجد', 'توجد', 'أريد', 'اريد', 'إعلان',
        'إعلانات', 'تبادل', 'ماذا', 'أين', 'متى', 'لدي', 'عندي', 'شكرا', 'مرحبا',
    ];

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

        // Annonces actives liées à la question (null = aucun mot utile, donc pas de recherche).
        [$mots, $categories] = $this->motsCles($message);
        $annonces = ($mots || $categories)
            ? (new AnnonceCRUD())->searchPublic($mots, $categories, self::MAX_ANNONCES)
            : null;

        // Libère la session pendant l'attente : sinon les autres pages du même visiteur restent bloquées.
        session_write_close();
        $reponse = Chatbot::ask($historique, lang(), $annonces);
        session_start();

        if ($reponse === null) {
            $this->json(['ok' => false, 'error' => t('chatbot.error')], 502);
        }

        // Liens affichés sous la réponse : construits ici avec url(), jamais par le modèle.
        $liens = array_map(
            fn(array $a) => ['titre' => $a['titre'], 'url' => url('annonce', ['id' => $a['id']])],
            $annonces ?? []
        );

        // Relit l'historique (il a pu être effacé pendant l'attente), ajoute l'échange, garde les 10 derniers.
        $historique = $_SESSION['chatbot'] ?? [];
        $historique[] = ['role' => 'user', 'text' => $message];
        $historique[] = ['role' => 'model', 'text' => $reponse, 'liens' => $liens];
        $_SESSION['chatbot'] = array_slice($historique, -self::MAX_HISTORIQUE);

        $this->json(['ok' => true, 'reply' => $reponse, 'liens' => $liens]);
    }

    /**
     * Mots à chercher dans les annonces + catégories citées dans la question (en fr, ar ou en).
     * Exemple : « Je cherche des tomates à Nabeul » => mots ['tomate', 'nabeul'].
     * @return array{0: string[], 1: string[]}
     */
    private function motsCles(string $question): array
    {
        $question = mb_strtolower($question);

        // Catégories : on compare avec leur nom dans les 3 langues (« بذور » ou « seeds » => graines).
        $categories = [];
        foreach ((array) config('categories') as $c) {
            foreach (array_keys(LANGUES) as $code) {
                $nom = mb_strtolower(with_lang($code, fn() => t_value('category', $c)));
                if (mb_strpos($question, $nom) !== false) {
                    $categories[] = $c;
                    break;
                }
            }
        }

        // Mots : lettres et chiffres seulement, 3 caractères au moins, sans les mots trop courants.
        $mots = [];
        foreach (preg_split('/[^\p{L}\p{N}]+/u', $question, -1, PREG_SPLIT_NO_EMPTY) as $mot) {
            if (mb_strlen($mot) < 3 || in_array($mot, self::MOTS_VIDES, true)) {
                continue;
            }
            if (mb_strlen($mot) > 4 && preg_match('/[sx]$/u', $mot)) {
                $mot = mb_substr($mot, 0, -1);   // pluriel simple : « tomates » => « tomate »
            }
            $mots[$mot] = true;                  // clé = pas de doublon
        }
        return [array_slice(array_keys($mots), 0, self::MAX_MOTS), $categories];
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
