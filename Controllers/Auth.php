<?php
declare(strict_types=1);

namespace Controllers;

use Models\Utilisateur;


final class Auth
{
    public static function login(Utilisateur $u): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'idUtilisateur' => $u->getIdUtilisateur(),
            'nom'           => $u->getNom(),
            'prenom'        => $u->getPrenom(),
            'role'          => $u->getRole(),
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): int
    {
        return (int) (self::user()['idUtilisateur'] ?? 0);
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /** Redirige vers la page de connexion si personne n'est connecté. */
    public static function require(): void
    {
        if (!self::check()) {
            flash('error', 'Connectez-vous pour continuer.');
            redirect('dev-login');
        }
    }

    public static function requireAdmin(): void
    {
        self::require();
        if (!self::isAdmin()) {
            (new FrontOffice\ErrorController())->forbidden();
            exit;
        }
    }
}
