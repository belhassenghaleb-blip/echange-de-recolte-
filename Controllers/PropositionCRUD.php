<?php
declare(strict_types=1);

namespace Controllers;

use Config;
use Models\Proposition;
use PDO;


class PropositionCRUD
{
    private PDO $db;

    
    private const SELECT = "SELECT p.*,
                                   CONCAT(u.prenom, ' ', u.nom) AS auteurNom,
                                   u.ville                      AS auteurVille,
                                   a.titre                      AS annonceTitre,
                                   a.statut                     AS annonceStatut,
                                   a.idUtilisateur              AS proprietaireId
                            FROM proposition p
                            INNER JOIN utilisateur u ON u.idUtilisateur = p.idUtilisateur
                            INNER JOIN annonce a     ON a.idAnnonce     = p.idAnnonce";

    public function __construct()
    {
        $this->db = Config::getConnexion();
    }

   
    public function find(int $id): ?Proposition
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.idProposition = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Proposition($row) : null;
    }

    /** @return Proposition[] */
    public function findByAnnonce(int $idAnnonce): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.idAnnonce = :a ORDER BY p.dateProposition DESC');
        $stmt->execute(['a' => $idAnnonce]);
        return array_map(fn(array $r) => new Proposition($r), $stmt->fetchAll());
    }

    /** Propositions faites par un membre. @return Proposition[] */
    public function findByUser(int $idUtilisateur): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.idUtilisateur = :u ORDER BY p.dateProposition DESC');
        $stmt->execute(['u' => $idUtilisateur]);
        return array_map(fn(array $r) => new Proposition($r), $stmt->fetchAll());
    }

 
    public function hasPending(int $idAnnonce, int $idUtilisateur): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM proposition
                                    WHERE idAnnonce = :a AND idUtilisateur = :u AND statut = 'en attente'");
        $stmt->execute(['a' => $idAnnonce, 'u' => $idUtilisateur]);
        return (bool) $stmt->fetchColumn();
    }

    

    public function add(Proposition $p): int
    {
        $this->db->prepare('INSERT INTO proposition (idAnnonce, idUtilisateur, offre, message)
                            VALUES (:a, :u, :offre, :msg)')
                 ->execute([
                     'a'     => $p->getIdAnnonce(),
                     'u'     => $p->getIdUtilisateur(),
                     'offre' => $p->getOffre(),
                     'msg'   => $p->getMessage(),
                 ]);
        return (int) $this->db->lastInsertId();
    }

   

    public function refuse(int $id): void
    {
        $this->db->prepare("UPDATE proposition SET statut = 'refusée' WHERE idProposition = :id")
                 ->execute(['id' => $id]);
    }

 
    public function accept(Proposition $p): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("UPDATE proposition SET statut = 'acceptée' WHERE idProposition = :id")
                     ->execute(['id' => $p->getIdProposition()]);
            $this->db->prepare("UPDATE proposition SET statut = 'refusée'
                                WHERE idAnnonce = :a AND idProposition <> :id AND statut = 'en attente'")
                     ->execute(['a' => $p->getIdAnnonce(), 'id' => $p->getIdProposition()]);
            $this->db->prepare("UPDATE annonce SET statut = 'échangée' WHERE idAnnonce = :a")
                     ->execute(['a' => $p->getIdAnnonce()]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM proposition WHERE idProposition = :id')->execute(['id' => $id]);
    }
}
