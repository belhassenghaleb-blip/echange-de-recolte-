<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\AnnonceCRUD;
use Controllers\Auth;
use Controllers\Controller;
use Controllers\ConversationCRUD;
use Controllers\NotificationCRUD;
use Controllers\Validator;
use Models\Conversation;

final class ConversationController extends Controller
{
    private const PAR_PAGE = 10;

    private ConversationCRUD $conversations;

    public function __construct()
    {
        $this->conversations = new ConversationCRUD();
    }

    /** Page « Mes messages ». */
    public function index(): void
    {
        Auth::require();
        $this->render('FrontOffice', 'messages', [
            'title'       => 'Mes messages',
            'currentPage' => 'messages',
            'result'      => $this->conversations->findByUser(Auth::id(), get_page(), self::PAR_PAGE),
            'moi'         => Auth::id(),
        ]);
    }

    /** Une conversation. L'ouvrir marque comme lus les messages reçus et la notification liée. */
    public function show(): void
    {
        Auth::require();
        $conversation = $this->findOr404($this->id($_GET));
        $id = (int) $conversation->getIdConversation();

        $this->conversations->markRead($id, Auth::id());
        (new NotificationCRUD())->markConversationRead($id, Auth::id());

        // Texte d'un envoi refusé : réaffiché une seule fois pour ne pas le perdre.
        $brouillon = $_SESSION['brouillon'][$id] ?? '';
        unset($_SESSION['brouillon'][$id]);

        $this->render('FrontOffice', 'conversation', [
            'title'        => 'Conversation',
            'currentPage'  => 'messages',
            'conversation' => $conversation,
            'messages'     => $this->conversations->findMessages($id),
            'brouillon'    => $brouillon,
            'moi'          => Auth::id(),
        ]);
    }

    /** Bouton « Contacter le vendeur » : ouvre la conversation de ce membre, ou la crée. */
    public function contact(): void
    {
        $this->requirePost();
        Auth::require();

        $annonce = (new AnnonceCRUD())->find($this->id($_POST, 'idAnnonce')) ?? $this->abort404();
        if ($annonce->getStatut() === 'signalée') {
            $this->abort404();   // annonce cachée au public
        }

        if ($annonce->getIdUtilisateur() === Auth::id()) {
            flash('error', 'Vous ne pouvez pas vous contacter vous-même.');
            redirect('annonce', ['id' => $annonce->getIdAnnonce()]);
        }
        if (!$annonce->isActive()) {
            flash('error', "Cette annonce n'est plus active.");
            redirect('annonce', ['id' => $annonce->getIdAnnonce()]);
        }

        redirect('conversation', ['id' => $this->conversations->openOrCreate($annonce->getIdAnnonce(), Auth::id())]);
    }

    /** Envoyer un message (puis redirection : recharger la page ne renvoie pas le message). */
    public function send(): void
    {
        $this->requirePost();
        Auth::require();

        $conversation = $this->findOr404($this->id($_POST));
        $id = (int) $conversation->getIdConversation();

        [$errors, $values] = Validator::message($_POST);
        if ($errors) {
            flash('error', implode(' ', $errors));
        } elseif (!$this->conversations->addMessage($conversation, Auth::id(), $values['message'])) {
            // L'expéditeur vient TOUJOURS de la session, jamais du formulaire.
            flash('error', 'Vous envoyez trop de messages (' . ConversationCRUD::MAX_PAR_MINUTE
                . ' par minute au maximum). Patientez un instant puis réessayez.');
            $errors = ['message' => 'limite'];
        }
        if ($errors && $values['message'] !== '') {
            $_SESSION['brouillon'][$id] = mb_substr($values['message'], 0, 1000);
        }
        redirect('conversation', ['id' => $id]);
    }

    /** Conversation dont le membre connecté est participant, sinon 404. */
    private function findOr404(int $id): Conversation
    {
        return $this->conversations->findForUser($id, Auth::id()) ?? $this->abort404();
    }
}
