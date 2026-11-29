<?php
declare(strict_types=1);

namespace Controllers;


final class Validator
{
    /** @return array{0: array<string,string>, 1: array<string,mixed>} */
    public static function annonce(array $in): array
    {
        $v = [
            'titre'           => trim((string) ($in['titre'] ?? '')),
            'categorie'       => (string) ($in['categorie'] ?? ''),
            'produit'         => trim((string) ($in['produit'] ?? '')),
            'description'     => trim((string) ($in['description'] ?? '')),
            'quantite'        => str_replace(',', '.', trim((string) ($in['quantite'] ?? ''))),
            'unite'           => (string) ($in['unite'] ?? ''),
            'echangeSouhaite' => trim((string) ($in['echangeSouhaite'] ?? '')),
            'localisation'    => trim((string) ($in['localisation'] ?? '')),
        ];
        $err = [];

        self::length($err, 'titre', $v['titre'], 3, 100, 'Le titre');
        if (!in_array($v['categorie'], \Config::get('categories'), true)) {
            $err['categorie'] = 'Choisissez une catégorie valide.';
        }
        self::length($err, 'produit', $v['produit'], 2, 60, 'Le produit');
        self::length($err, 'description', $v['description'], 10, 1000, 'La description');
        if (!is_numeric($v['quantite']) || (float) $v['quantite'] <= 0 || (float) $v['quantite'] > 100000) {
            $err['quantite'] = 'La quantité doit être un nombre entre 0 et 100 000.';
        }
        if (!in_array($v['unite'], \Config::get('units'), true)) {
            $err['unite'] = 'Choisissez une unité valide.';
        }
        self::length($err, 'echangeSouhaite', $v['echangeSouhaite'], 3, 150, "L'échange souhaité");
        self::length($err, 'localisation', $v['localisation'], 2, 80, 'La localisation');

        return [$err, $v];
    }

    /** @return array{0: array<string,string>, 1: array<string,mixed>} */
    public static function proposition(array $in): array
    {
        $v = [
            'offre'   => trim((string) ($in['offre'] ?? '')),
            'message' => trim((string) ($in['message'] ?? '')),
        ];
        $err = [];
        self::length($err, 'offre', $v['offre'], 3, 150, 'Votre offre');
        if (mb_strlen($v['message']) > 500) {
            $err['message'] = 'Le message ne doit pas dépasser 500 caractères.';
        }
        return [$err, $v];
    }

    private static function length(array &$err, string $field, string $value, int $min, int $max, string $label): void
    {
        $len = mb_strlen($value);
        if ($len < $min || $len > $max) {
            $err[$field] = "$label doit contenir entre $min et $max caractères.";
        }
    }
}
