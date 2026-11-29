<?php
declare(strict_types=1);

namespace Controllers;

use Config;
use Models\Utilisateur;
use PDO;

class UtilisateurCRUD
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Config::getConnexion();
    }

    public function find(int $id): ?Utilisateur
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateur WHERE idUtilisateur = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Utilisateur($row) : null;
    }

    /** @return Utilisateur[] */
    public function all(): array
    {
        $rows = $this->db->query('SELECT * FROM utilisateur ORDER BY role DESC, prenom')->fetchAll();
        return array_map(fn(array $r) => new Utilisateur($r), $rows);
    }
}
