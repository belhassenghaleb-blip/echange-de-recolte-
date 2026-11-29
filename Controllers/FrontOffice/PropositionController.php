<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\AnnonceCRUD;
use Controllers\Auth;
use Controllers\Controller;
use Controllers\PropositionCRUD;
use Controllers\Validator;
use Models\Proposition;

final class PropositionController extends Controller
{
    private PropositionCRUD $propositions;

    public function __construct()
    {
        $this->propositions = new PropositionCRUD();
    }

    /** Faire une proposition sur l'annonce d'un autre membre. */
    public function create(): void
    {
        $this->requirePost();
        Auth::require();

        $annonce = (new AnnonceCRUD())->find($this->id($_POST, 'idAnnonce')) ?? $this->abort404();
        $back = ['id' => $annonce->getIdAnnonce()];

        if (!$annonce->isActive()) {
            flash('error', "Cette annonce n'accepte plus de propositions.");
        } elseif ($annonce->getIdUtilisateur() === Auth::id()) {
            flash('error', 'Vous ne pouvez pas faire une proposition sur votre propre annonce.');
        } elseif ($this->propositions->hasPending($annonce->getIdAnnonce(), Auth::id())) {
            flash('error', 'Vous avez déjà une proposition en attente sur cette annonce.');
        } else {
            [$errors, $values] = Validator::proposition($_POST);
            if ($errors) {
                flash('error', implode(' ', $errors));
            } else {
                $this->propositions->add(new Proposition($values + [
                    'idAnnonce' => $annonce->getIdAnnonce(), 'idUtilisateur' => Auth::id(),
                ]));
                flash('success', 'Votre proposition a été envoyée.');
            }
        }
        redirect('annonce', $back);
    }

    /** Le propriétaire de l'annonce accepte ou refuse une proposition. */
    public function answer(): void
    {
        $this->requirePost();
        Auth::require();

        $proposition = $this->propositions->find($this->id($_POST)) ?? $this->abort404();
        if ((int) $proposition->getExtra('proprietaireId') !== Auth::id()) {
            $this->abort403();
        }
        if (!$proposition->isPending()) {
            flash('error', 'Cette proposition a déjà reçu une réponse.');
        } elseif (($_POST['action'] ?? '') === 'accept') {
            $this->propositions->accept($proposition);
            flash('success', 'Proposition acceptée : votre annonce est marquée comme échangée.');
        } elseif (($_POST['action'] ?? '') === 'refuse') {
            $this->propositions->refuse($proposition->getIdProposition());
            flash('success', 'Proposition refusée.');
        }
        redirect('annonce', ['id' => $proposition->getIdAnnonce()]);
    }

    /** L'auteur retire sa proposition tant qu'elle est en attente. */
    public function cancel(): void
    {
        $this->requirePost();
        Auth::require();

        $proposition = $this->propositions->find($this->id($_POST)) ?? $this->abort404();
        if ($proposition->getIdUtilisateur() !== Auth::id()) {
            $this->abort403();
        }
        if ($proposition->isPending()) {
            $this->propositions->delete($proposition->getIdProposition());
            flash('success', 'Proposition retirée.');
        }
        redirect('mes-propositions');
    }

    public function mine(): void
    {
        Auth::require();
        $this->render('FrontOffice', 'mes_propositions', [
            'title' => 'Mes propositions', 'currentPage' => 'mes-propositions',
            'propositions' => $this->propositions->findByUser(Auth::id()),
        ]);
    }
}
