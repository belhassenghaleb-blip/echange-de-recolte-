<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\Auth;
use Controllers\Controller;
use Controllers\NotificationCRUD;
use Models\Notification;

final class NotificationController extends Controller
{
    private const PAR_PAGE = 10;

    private NotificationCRUD $notifications;

    public function __construct()
    {
        $this->notifications = new NotificationCRUD();
    }

    /** Page « Mes notifications » (paginée, les plus récentes d'abord). */
    public function index(): void
    {
        Auth::require();
        $result = $this->notifications->findByUser(Auth::id(), get_page(), self::PAR_PAGE);
        $this->render('FrontOffice', 'notifications', [
            'title'       => 'Mes notifications',
            'currentPage' => 'notifications',
            'result'      => $result,
            'nonLues'     => $this->notifications->countUnread(Auth::id()),
        ]);
    }

    /**
     * Ouvrir une notification : POST + CSRF (on MODIFIE la base, donc jamais en GET).
     * markRead() vérifie que la notification appartient au membre connecté, sinon 404 :
     * on ne révèle même pas qu'elle existe.
     */
    public function open(): void
    {
        $this->requirePost();
        Auth::require();

        $notification = $this->notifications->findForUser($this->id($_POST), Auth::id()) ?? $this->abort404();
        $this->notifications->markRead($notification->getIdNotification(), Auth::id());

        [$page, $params] = $this->cible($notification);
        redirect($page, $params);
    }

    /** « Tout marquer comme lu ». */
    public function readAll(): void
    {
        $this->requirePost();
        Auth::require();

        $n = $this->notifications->markAllRead(Auth::id());
        flash('success', $n > 0 ? 'Toutes les notifications sont marquées comme lues.' : 'Aucune notification non lue.');
        redirect('notifications');
    }

    /**
     * JSON pour la cloche : { "nonLues": n }. Appelé par app.js toutes les 30 s.
     * Visiteur non connecté → 401 en JSON (pas de redirection vers une page HTML).
     */
    public function count(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['erreur' => 'Non connecté.']);
            return;
        }
        $idUtilisateur = Auth::id();
        // On libère la session tout de suite : les autres requêtes du même membre
        // (pages ouvertes dans d'autres onglets) ne restent pas bloquées pendant la requête.
        session_write_close();

        echo json_encode(['nonLues' => $this->notifications->countUnread($idUtilisateur)]);
    }

    /**
     * Page à ouvrir, reconstruite à partir du TYPE et des IDS (aucune URL n'est stockée en base).
     * Les droits sont revérifiés par la page de destination (annonce cachée → 404, conversation → participants).
     * @return array{0: string, 1: array<string, int>}
     */
    private function cible(Notification $n): array
    {
        return match ($n->getType()) {
            'nouveau_message' => ['conversation', ['id' => (int) $n->getIdConversation()]],
            default           => ['annonce', ['id' => $n->getIdAnnonce()]],
        };
    }
}
