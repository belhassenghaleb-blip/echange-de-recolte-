<?php
declare(strict_types=1);

namespace Controllers;

use Config;
use Models\Annonce;
use PDO;


class AnnonceCRUD
{
    private PDO $db;

    /** Annonce + nom et ville de l'auteur (INNER JOIN avec utilisateur). */
    private const SELECT = "SELECT a.*, CONCAT(u.prenom, ' ', u.nom) AS auteurNom, u.ville AS auteurVille
                            FROM annonce a
                            INNER JOIN utilisateur u ON u.idUtilisateur = a.idUtilisateur";

    /** Colonnes de tri autorisées (paramètre « tri ») => expression SQL. Rien d'autre n'entre dans ORDER BY. */
    private const TRIS = [
        'id'           => 'a.idAnnonce',
        'titre'        => 'a.titre',
        'auteur'       => 'auteurNom',
        'categorie'    => 'CAST(a.categorie AS CHAR)',
        'signalements' => 'a.nbSignalements',
        'statut'       => 'CAST(a.statut AS CHAR)',
        'date'         => 'a.datePublication',
    ];

    public function __construct()
    {
        $this->db = Config::getConnexion();
    }

    // ------------------------------------------------------------------ READ

    public function find(int $id): ?Annonce
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE a.idAnnonce = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Annonce($row) : null;
    }

   
    /**
     * Clause WHERE + paramètres liés pour les filtres (statut, categorie, localisation, q, du, au).
     * Partagée par search() (liste paginée) et findAll() (exports) : une seule logique de filtres.
     * @return array{0: string, 1: array<string, string>}
     */
    private function where(array $f): array
    {
        $where = [];
        $params = [];
        if (!empty($f['statut'])) {
            $where[] = 'a.statut = :statut';
            $params['statut'] = $f['statut'];
        }
        if (!empty($f['categorie'])) {
            $where[] = 'a.categorie = :categorie';
            $params['categorie'] = $f['categorie'];
        }
        if (!empty($f['localisation'])) {
            $where[] = 'a.localisation LIKE :loc';
            $params['loc'] = '%' . self::escapeLike($f['localisation']) . '%';
        }
        if (!empty($f['q'])) {
            $where[] = '(a.titre LIKE :q1 OR a.produit LIKE :q2 OR a.description LIKE :q3)';
            $params['q1'] = $params['q2'] = $params['q3'] = '%' . self::escapeLike($f['q']) . '%';
        }
        if (!empty($f['du'])) {
            $where[] = 'a.datePublication >= :du';
            $params['du'] = $f['du'];
        }
        if (!empty($f['au'])) {
            $where[] = 'a.datePublication < DATE_ADD(:au, INTERVAL 1 DAY)';   // jour de fin compris
            $params['au'] = $f['au'];
        }
        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    /** ORDER BY à partir de « tri » et « sens ». Par défaut : les plus récentes d'abord. L'id évite un ordre instable. */
    private function orderBy(array $f): string
    {
        $colonne = self::TRIS[$f['tri'] ?? ''] ?? null;
        if ($colonne === null) {
            return ' ORDER BY a.datePublication DESC, a.idAnnonce DESC';
        }
        return ' ORDER BY ' . $colonne . (($f['sens'] ?? '') === 'desc' ? ' DESC' : ' ASC') . ', a.idAnnonce DESC';
    }

    /** Toutes les annonces correspondant aux filtres, sans pagination (exports CSV / PDF). @return Annonce[] */
    public function findAll(array $f): array
    {
        [$clause, $params] = $this->where($f);
        $stmt = $this->db->prepare(self::SELECT . $clause . $this->orderBy($f));
        $stmt->execute($params);
        return array_map(fn(array $r) => new Annonce($r), $stmt->fetchAll());
    }

    public function search(array $f, int $page, int $perPage): array
    {
        [$clause, $params] = $this->where($f);

        $count = $this->db->prepare('SELECT COUNT(*) FROM annonce a' . $clause);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $stmt = $this->db->prepare(self::SELECT . $clause . $this->orderBy($f) . ' LIMIT :lim OFFSET :off');
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => array_map(fn(array $r) => new Annonce($r), $stmt->fetchAll()),
            'total' => $total,
            'pages' => $pages,
            'page'  => $page,
        ];
    }

    /**
     * Dans un LIKE, % et _ sont des jokers : on les protège avec \ pour qu'ils soient
     * cherchés comme de vrais caractères (ex. q="%" ne doit pas renvoyer toutes les annonces).
     */
    private static function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }

    /** Annonces d'un membre, avec le nombre de propositions en attente. @return Annonce[] */
    public function findByUser(int $idUtilisateur): array
    {
        $sql = "SELECT a.*,
                       (SELECT COUNT(*) FROM proposition p
                         WHERE p.idAnnonce = a.idAnnonce AND p.statut = 'en attente') AS nbEnAttente
                FROM annonce a
                WHERE a.idUtilisateur = :u
                ORDER BY a.datePublication DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['u' => $idUtilisateur]);
        return array_map(fn(array $r) => new Annonce($r), $stmt->fetchAll());
    }

    /**
     * Nombre d'annonces actives par localisation (page « Carte des annonces »).
     * TRIM ignore les espaces autour ; la collation utf8mb4_unicode_ci ignore la casse et les accents,
     * donc « Béja », « beja » et « BEJA » forment un seul groupe. MIN() choisit un nom stable à afficher.
     * @return array<int, array{lieu: string, nb: int}>
     */
    public function countByLocalisation(): array
    {
        $stmt = $this->db->prepare(
            "SELECT MIN(TRIM(localisation)) AS lieu, COUNT(*) AS nb
             FROM annonce
             WHERE statut = :statut AND TRIM(localisation) <> ''
             GROUP BY TRIM(localisation)
             ORDER BY nb DESC, lieu ASC"
        );
        $stmt->execute(['statut' => 'active']);
        return array_map(
            fn(array $r) => ['lieu' => (string) $r['lieu'], 'nb' => (int) $r['nb']],
            $stmt->fetchAll()
        );
    }

    /**
     * Suggestions à base de règles : annonces actives des autres membres,
     * celles dont la catégorie correspond aux catégories du membre passent en premier.
     * @return Annonce[]
     */
    public function suggestions(int $idUtilisateur, int $limit): array
    {
        $sql = self::SELECT . " WHERE a.statut = 'active' AND a.idUtilisateur <> :u1
                ORDER BY (a.categorie IN (SELECT categorie FROM annonce WHERE idUtilisateur = :u2)) DESC,
                         a.datePublication DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':u1', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':u2', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn(array $r) => new Annonce($r), $stmt->fetchAll());
    }


    public function add(Annonce $a): int
    {
        $sql = 'INSERT INTO annonce
                    (idUtilisateur, titre, categorie, produit, description, quantite, unite, echangeSouhaite, localisation, photo)
                VALUES
                    (:u, :titre, :cat, :produit, :descr, :qte, :unite, :echange, :loc, :photo)';
        // L'annonce et les notifications « nouvelle_annonce » sont dans la MÊME transaction :
        // si l'une échoue, rien n'est enregistré.
        $this->db->beginTransaction();
        try {
            $this->db->prepare($sql)->execute([
                'u'       => $a->getIdUtilisateur(),
                'titre'   => $a->getTitre(),
                'cat'     => $a->getCategorie(),
                'produit' => $a->getProduit(),
                'descr'   => $a->getDescription(),
                'qte'     => $a->getQuantite(),
                'unite'   => $a->getUnite(),
                'echange' => $a->getEchangeSouhaite(),
                'loc'     => $a->getLocalisation(),
                'photo'   => $a->getPhoto(),
            ]);
            $id = (int) $this->db->lastInsertId();

            // Tous les autres membres sont prévenus (l'auteur est exclu).
            (new NotificationCRUD())->notifyAllExcept($a->getIdUtilisateur(), 'nouvelle_annonce', $id, $a->getTitre());

            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }


    public function update(Annonce $a): void
    {
        $sql = 'UPDATE annonce
                SET titre = :titre, categorie = :cat, produit = :produit, description = :descr,
                    quantite = :qte, unite = :unite, echangeSouhaite = :echange,
                    localisation = :loc, photo = :photo
                WHERE idAnnonce = :id';
        $this->db->prepare($sql)->execute([
            'titre'   => $a->getTitre(),
            'cat'     => $a->getCategorie(),
            'produit' => $a->getProduit(),
            'descr'   => $a->getDescription(),
            'qte'     => $a->getQuantite(),
            'unite'   => $a->getUnite(),
            'echange' => $a->getEchangeSouhaite(),
            'loc'     => $a->getLocalisation(),
            'photo'   => $a->getPhoto(),
            'id'      => $a->getIdAnnonce(),
        ]);
    }

    public function updateStatus(int $id, string $statut): void
    {
        $this->db->prepare('UPDATE annonce SET statut = :s WHERE idAnnonce = :id')
                 ->execute(['s' => $statut, 'id' => $id]);
    }


    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM annonce WHERE idAnnonce = :id')->execute(['id' => $id]);
    }

    // ---- Actions groupées (back office) : une seule requête pour toutes les annonces cochées

    /** Annonces existantes parmi ces identifiants. @param int[] $ids @return Annonce[] */
    public function findMany(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $stmt = $this->db->prepare(self::SELECT . ' WHERE a.idAnnonce IN (' . self::marks($ids) . ')');
        $stmt->execute($ids);
        return array_map(fn(array $r) => new Annonce($r), $stmt->fetchAll());
    }

    /** @param int[] $ids liste non vide */
    public function updateStatusMany(array $ids, string $statut): void
    {
        $this->db->prepare('UPDATE annonce SET statut = ? WHERE idAnnonce IN (' . self::marks($ids) . ')')
                 ->execute([$statut, ...$ids]);
    }

    /** @param int[] $ids liste non vide */
    public function deleteMany(array $ids): void
    {
        $this->db->prepare('DELETE FROM annonce WHERE idAnnonce IN (' . self::marks($ids) . ')')->execute($ids);
    }

    /** « ?,?,? » : un paramètre lié par identifiant. */
    private static function marks(array $ids): string
    {
        return implode(',', array_fill(0, count($ids), '?'));
    }

  

    public function hasReported(int $idAnnonce, int $idUtilisateur): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM signalement WHERE idAnnonce = :a AND idUtilisateur = :u');
        $stmt->execute(['a' => $idAnnonce, 'u' => $idUtilisateur]);
        return (bool) $stmt->fetchColumn();
    }

        /**
     * Signale une annonce (un seul signalement par membre).
     * Au-delà du seuil (config « report_threshold »), l'annonce devient « signalée ».
     * @return bool false si le membre avait déjà signalé cette annonce
     */
    public function report(int $idAnnonce, int $idUtilisateur): bool
    {
        $this->db->beginTransaction();
        try {
            $insert = $this->db->prepare('INSERT IGNORE INTO signalement (idAnnonce, idUtilisateur) VALUES (:a, :u)');
            $insert->execute(['a' => $idAnnonce, 'u' => $idUtilisateur]);
            if ($insert->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }
            $this->db->prepare('UPDATE annonce SET nbSignalements = nbSignalements + 1 WHERE idAnnonce = :a')
                     ->execute(['a' => $idAnnonce]);
            $passage = $this->db->prepare("UPDATE annonce SET statut = 'signalée'
                                           WHERE idAnnonce = :a AND statut = 'active' AND nbSignalements >= :seuil");
            $passage->execute(['a' => $idAnnonce, 'seuil' => (int) Config::get('report_threshold')]);

            // rowCount() = 1 seulement au moment où l'annonce PASSE de « active » à « signalée » :
            // l'auteur est prévenu une seule fois, dans la même transaction que le signalement.
            if ($passage->rowCount() === 1) {
                $stmt = $this->db->prepare('SELECT idUtilisateur, titre FROM annonce WHERE idAnnonce = :a');
                $stmt->execute(['a' => $idAnnonce]);
                $annonce = $stmt->fetch();
                (new NotificationCRUD())->notify((int) $annonce['idUtilisateur'], 'annonce_signalee', $idAnnonce, (string) $annonce['titre']);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

   /**
     * Statistiques globales des annonces (back office).
     */
    public function stats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(statut = 'active')   AS actives,
                    SUM(statut = 'échangée') AS echangees,
                    SUM(statut = 'signalée') AS signalees
             FROM annonce"
        )->fetch();

        return [
            'total'        => (int) ($row['total'] ?? 0),
            'actives'      => (int) ($row['actives'] ?? 0),
            'echangees'    => (int) ($row['echangees'] ?? 0),
            'signalees'    => (int) ($row['signalees'] ?? 0),
            'membres'      => (int) $this->db->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn(),
            'propositions' => (int) $this->db->query('SELECT COUNT(*) FROM proposition')->fetchColumn(),
        ];
    }

    /** Nombre d'annonces « signalée » (compteur rouge du menu de l'administration). */
    public function countReported(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM annonce WHERE statut = 'signalée'")->fetchColumn();
    }

    /** Produits les plus publiés. @return array<int, array{produit: string, nb: int}> */
    public function topProducts(int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT produit, COUNT(*) AS nb FROM annonce
                                    GROUP BY produit ORDER BY nb DESC, produit LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
