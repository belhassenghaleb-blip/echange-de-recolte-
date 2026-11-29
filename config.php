<?php
declare(strict_types=1);

final class Config
{
  
    private const SETTINGS = [
        'debug'            => true,
        'dev_login'        => true,   // mettre false quand le Module 1 (Utilisateurs) fournit le vrai login
        'per_page'         => 9,      // annonces par page
        'report_threshold' => 3,      // nombre de signalements avant qu'une annonce devienne « signalée »
        'units'            => ['kg', 'g', 'pièce', 'botte', 'litre', 'sachet'],
        'categories'       => ['graines', 'fruits', 'légumes', 'herbes'],
    ];

    private const DB_HOST = 'localhost';
    private const DB_NAME = 'racines_de_demain';
    private const DB_USER = 'root';
    private const DB_PASS = '';

    private static ?PDO $pdo = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::SETTINGS[$key] ?? $default;
    }

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';charset=utf8mb4';
            try {
                self::$pdo = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // erreurs SQL = exceptions
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // tableaux associatifs
                    PDO::ATTR_EMULATE_PREPARES   => false,                    // vraies requêtes préparées
                ]);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                throw new RuntimeException('Connexion à la base de données impossible.', 0, $e);
            }
        }
        return self::$pdo;
    }
}
