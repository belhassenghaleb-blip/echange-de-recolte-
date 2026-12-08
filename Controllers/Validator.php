<?php
declare(strict_types=1);

namespace Controllers;


final class Validator
{
    /** Quantité max (même limite que la contrainte CHECK de la table annonce). */
    private const QTE_MAX = 100000;

    /** @return array{0: array<string,string>, 1: array<string,mixed>} */
    public static function annonce(array $in): array
    {
        $err = [];
        $v = [
            'titre'           => self::field($in, 'titre', $err),
            'categorie'       => self::field($in, 'categorie', $err),
            'produit'         => self::field($in, 'produit', $err),
            'description'     => self::field($in, 'description', $err),
            'quantite'        => str_replace(',', '.', self::field($in, 'quantite', $err)), // « 2,5 » => « 2.5 »
            'unite'           => self::field($in, 'unite', $err),
            'echangeSouhaite' => self::field($in, 'echangeSouhaite', $err),
            'localisation'    => self::field($in, 'localisation', $err),
        ];

        // Longueurs = VARCHAR de racines_de_demain.sql = maxlength des formulaires
        self::length($err, 'titre', $v['titre'], 3, 100, 'Le titre');
        if (!isset($err['categorie']) && !in_array($v['categorie'], \Config::get('categories'), true)) {
            $err['categorie'] = 'Choisissez une catégorie valide.';
        }
        self::length($err, 'produit', $v['produit'], 2, 60, 'Le produit');
        self::length($err, 'description', $v['description'], 10, 1000, 'La description');
        // Uniquement des chiffres, avec au plus 2 décimales (DECIMAL(10,2)) : refuse « 1e5 », « abc », « INF », « -3 »
        if (!isset($err['quantite'])
            && (preg_match('/^\d{1,6}(?:\.\d{1,2})?\z/', $v['quantite']) !== 1
                || (float) $v['quantite'] <= 0
                || (float) $v['quantite'] > self::QTE_MAX)) {
            $err['quantite'] = 'La quantité doit être un nombre entre 0 et 100 000 (2 décimales max).';
        }
        if (!isset($err['unite']) && !in_array($v['unite'], \Config::get('units'), true)) {
            $err['unite'] = 'Choisissez une unité valide.';
        }
        self::length($err, 'echangeSouhaite', $v['echangeSouhaite'], 3, 150, "L'échange souhaité");
        self::length($err, 'localisation', $v['localisation'], 2, 80, 'La localisation');

        return [$err, $v];
    }

    /** @return array{0: array<string,string>, 1: array<string,mixed>} */
    public static function proposition(array $in): array
    {
        $err = [];
        $v = [
            'offre'   => self::field($in, 'offre', $err),
            'message' => self::field($in, 'message', $err),
        ];
        self::length($err, 'offre', $v['offre'], 3, 150, 'Votre offre');        // obligatoire, VARCHAR(150)
        if (!isset($err['message']) && mb_strlen($v['message'], 'UTF-8') > 500) { // facultatif, VARCHAR(500)
            $err['message'] = 'Le message ne doit pas dépasser 500 caractères.';
        }
        return [$err, $v];
    }

    /** Message du chat. @return array{0: array<string,string>, 1: array<string,string>} */
    public static function message(array $in): array
    {
        $err = [];
        // Un retour à la ligne est envoyé « \r\n » : il compte pour 1 caractère, comme dans le navigateur.
        $v = ['message' => str_replace("\r\n", "\n", self::field($in, 'message', $err))];
        if (!isset($err['message']) && $v['message'] === '') {
            $err['message'] = 'Le message est obligatoire.';
        }
        self::length($err, 'message', $v['message'], 1, 1000, 'Le message');
        return [$err, $v];
    }

    /**
     * Lit un champ du formulaire sans jamais faire (string) sur un tableau.
     * Renvoie la valeur nettoyée (trim), ou '' + une erreur si le champ n'est pas un texte UTF-8.
     */
    private static function field(array $in, string $key, array &$err): string
    {
        $value = $in[$key] ?? '';
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
            $err[$key] = 'Champ invalide.';
            return '';
        }
        return trim($value);
    }

    private static function length(array &$err, string $field, string $value, int $min, int $max, string $label): void
    {
        if (isset($err[$field])) {
            return; // une erreur plus précise existe déjà (champ invalide)
        }
        $len = mb_strlen($value, 'UTF-8');
        if ($len < $min || $len > $max) {
            $err[$field] = "$label doit contenir entre $min et $max caractères.";
        }
    }
}
