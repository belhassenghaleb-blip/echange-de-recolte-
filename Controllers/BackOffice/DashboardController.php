<?php
declare(strict_types=1);

namespace Controllers\BackOffice;

use Controllers\AnnonceCRUD;
use Controllers\Auth;
use Controllers\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $annonces = new AnnonceCRUD();

        $this->render('BackOffice', 'dashboard', [
            'title' => t('admin.dashboard'), 'currentPage' => 'admin',
            'stats'       => $annonces->stats(),
            'moderation'  => $annonces->search(['statut' => 'signalée'], 1, 20)['items'],
            'topProducts' => $annonces->topProducts(5),
        ]);
    }
}
