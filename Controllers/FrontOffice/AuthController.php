<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Config;
use Controllers\Auth;
use Controllers\Controller;
use Controllers\UtilisateurCRUD;

/** Connexion de démonstration (à remplacer par le login du Module 1 : 'dev_login' => false). */
final class AuthController extends Controller
{
    public function devLogin(): void
    {
        if (!Config::get('dev_login')) {
            $this->abort404();
        }
        $users = new UtilisateurCRUD();

        if ($this->isPost()) {
            verify_csrf();
            $user = $users->find($this->id($_POST, 'idUtilisateur'));
            if ($user === null) {
                flash('error', 'Utilisateur inconnu.');
                redirect('dev-login');
            }
            Auth::login($user);
            flash('success', 'Bienvenue ' . $user->getPrenom() . ' !');
            redirect($user->isAdmin() ? 'admin' : 'annonces');
        }

        $this->render('FrontOffice', 'dev_login', [
            'title' => 'Connexion', 'currentPage' => 'dev-login', 'users' => $users->all(),
        ]);
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        flash('success', 'Vous êtes déconnecté.');
        redirect('annonces');
    }
}
