<?php
declare(strict_types=1);

namespace Controllers\BackOffice;

use Config;
use Controllers\AnnonceCRUD;
use Controllers\Auth;
use Controllers\Controller;
use Controllers\Export;
use Controllers\Pdf;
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
        $query = $this->filters();

        $this->render('BackOffice', 'annonces', [
            'title' => 'Annonces', 'currentPage' => 'admin-annonces',
            'filters' => $query + ['q' => '', 'statut' => '', 'categorie' => ''],
            'query'   => $query,
            'categories' => Config::get('categories'),
            'result'  => $this->annonces->search($query, get_page(), 15),
        ]);
    }

    /** Export Excel (CSV) de toutes les annonces correspondant aux filtres actuels, sans pagination. */
    public function csv(): void
    {
        Auth::requireAdmin();

        $rows = array_map(fn(Annonce $a) => [
            (int) $a->getIdAnnonce(),
            $a->getTitre(),
            $a->getCategorie(),
            $a->getProduit(),
            Export::number($a->getQuantite()),
            $a->getUnite(),
            $a->getEchangeSouhaite(),
            $a->getLocalisation(),
            $a->getStatut(),
            $a->getNbSignalements(),
            (string) $a->getExtra('auteurNom', ''),
            date_fr($a->getDatePublication()),
        ], $this->annonces->findAll($this->filters()));

        Export::csv('annonces-' . Export::today() . '.csv', [
            'ID', 'Titre', 'Catégorie', 'Produit', 'Quantité', 'Unité', 'Échange souhaité',
            'Localisation', 'Statut', 'Signalements', 'Auteur', 'Date de publication',
        ], $rows);
    }

    /** Rapport PDF (paysage) de toutes les annonces correspondant aux filtres actuels. */
    public function pdf(): void
    {
        Auth::requireAdmin();
        $query = $this->filters();

        if (!Pdf::available()) {
            flash('error', "Export PDF indisponible : lancez « composer install » dans le dossier du projet.");
            redirect('admin-annonces', $query);
        }

        $html = $this->capture('BackOffice', 'annonces', [
            'annonces'    => $this->annonces->findAll($query),
            'filters'     => $query,
            'generatedAt' => Pdf::generatedAt(),
        ]);
        Pdf::download($html, 'rapport-annonces-' . Export::today() . '.pdf', 'landscape', true);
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

    /**
     * Filtres de la liste lus dans l'URL (q, statut, categorie) et vérifiés.
     * Partagés par index(), csv() et le rapport PDF : la liste et les exports montrent les mêmes annonces.
     * @return array<string, string>
     */
    private function filters(): array
    {
        $query = array_filter([
            'q'         => trim(get_string('q')),
            'statut'    => get_string('statut'),
            'categorie' => get_string('categorie'),
        ], 'strlen');
        if (isset($query['statut']) && !in_array($query['statut'], Annonce::STATUTS, true)) {
            unset($query['statut']);
        }
        if (isset($query['categorie']) && !in_array($query['categorie'], Config::get('categories'), true)) {
            unset($query['categorie']);
        }
        return $query;
    }
}
