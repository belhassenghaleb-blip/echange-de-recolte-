<?php
declare(strict_types=1);

namespace Controllers\BackOffice;

use Config;
use Controllers\AnnonceCRUD;
use Controllers\Auth;
use Controllers\Controller;
use Controllers\PropositionCRUD;
use Controllers\Upload;
use Models\Annonce;

/** Back Office : gérer les annonces / supprimer une annonce signalée. */
final class AnnonceController extends Controller
{
    private AnnonceCRUD $annonces;

    public function __construct()
    {
        $this->annonces = new AnnonceCRUD();
    }

    public function index(): void
    {
        Auth::requireAdmin();

        $query = array_filter([
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'statut'    => (string) ($_GET['statut'] ?? ''),
            'categorie' => (string) ($_GET['categorie'] ?? ''),
        ], 'strlen');
        if (isset($query['statut']) && !in_array($query['statut'], Annonce::STATUTS, true)) {
            unset($query['statut']);
        }
        if (isset($query['categorie']) && !in_array($query['categorie'], Config::get('categories'), true)) {
            unset($query['categorie']);
        }

        $this->render('BackOffice', 'annonces', [
            'title' => 'Annonces', 'currentPage' => 'admin-annonces',
            'filters' => $query + ['q' => '', 'statut' => '', 'categorie' => ''],
            'query'   => $query,
            'result'  => $this->annonces->search($query, (int) ($_GET['p'] ?? 1), 15),
        ]);
    }

    public function show(): void
    {
        Auth::requireAdmin();
        $annonce = $this->annonces->find($this->id($_GET)) ?? $this->abort404();

        $this->render('BackOffice', 'annonce', [
            'title' => $annonce->getTitre(), 'currentPage' => 'admin-annonces',
            'annonce'      => $annonce,
            'propositions' => (new PropositionCRUD())->findByAnnonce($annonce->getIdAnnonce()),
        ]);
    }

    public function status(): void
    {
        $this->requirePost();
        Auth::requireAdmin();
        $annonce = $this->annonces->find($this->id($_POST)) ?? $this->abort404();
        $statut = (string) ($_POST['statut'] ?? '');

        if (in_array($statut, Annonce::STATUTS, true)) {
            $this->annonces->updateStatus($annonce->getIdAnnonce(), $statut);
            flash('success', 'Statut mis à jour.');
        } else {
            flash('error', 'Statut invalide.');
        }
        if (($_POST['from'] ?? '') === 'detail') {
            redirect('admin-annonce', ['id' => $annonce->getIdAnnonce()]);
        }
        redirect('admin-annonces');
    }

    public function delete(): void
    {
        $this->requirePost();
        Auth::requireAdmin();
        $annonce = $this->annonces->find($this->id($_POST)) ?? $this->abort404();

        Upload::delete($annonce->getPhoto());
        $this->annonces->delete($annonce->getIdAnnonce());
        flash('success', 'Annonce supprimée (ses propositions et signalements aussi).');
        redirect('admin-annonces');
    }
}
