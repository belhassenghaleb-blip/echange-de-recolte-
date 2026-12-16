<?php
declare(strict_types=1);

namespace Controllers\BackOffice;

use Controllers\Controller;

/**
 * Base des pages « liste » de l'administration : lecture et vérification des paramètres communs de l'URL.
 * du, au = période ; tri, sens = colonne et sens du tri ; parPage = lignes par page.
 */
abstract class ListController extends Controller
{
    protected const PAR_PAGE = [10, 15, 25, 50, 100];
    protected const PAR_PAGE_DEFAUT = 15;

    /** Texte d'un paramètre, ou '' s'il est absent ou si ce n'est pas une chaîne (?q[]=x). */
    protected function text(array $source, string $key): string
    {
        $value = $source[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    /** Valeur d'un paramètre seulement si elle fait partie de la liste autorisée, sinon ''. */
    protected function choice(array $source, string $key, array $allowed): string
    {
        $value = $this->text($source, $key);
        return in_array($value, $allowed, true) ? $value : '';
    }

    /**
     * Paramètres communs, vérifiés. Les valeurs vides ou par défaut sont retirées (adresses plus courtes).
     * @param list<string> $colonnes colonnes de tri autorisées
     * @return array<string, string>
     */
    protected function listParams(array $source, array $colonnes): array
    {
        $du = $this->date($source, 'du');
        $au = $this->date($source, 'au');
        if ($du !== '' && $au !== '' && $du > $au) {
            [$du, $au] = [$au, $du];   // dates saisies dans le mauvais ordre
        }
        $tri = $this->choice($source, 'tri', $colonnes);
        $parPage = $this->choice($source, 'parPage', array_map('strval', self::PAR_PAGE));

        return array_filter([
            'du'      => $du,
            'au'      => $au,
            'tri'     => $tri,
            'sens'    => $tri === '' ? '' : ($this->text($source, 'sens') === 'desc' ? 'desc' : 'asc'),
            'parPage' => $parPage === (string) self::PAR_PAGE_DEFAUT ? '' : $parPage,
        ], 'strlen');
    }

    /**
     * Variables communes des vues de liste : tri affiché (pour sort_th) et lignes par page.
     * $defaut et $sens = tri utilisé quand rien n'est choisi.
     */
    protected function listVars(string $page, array $query, string $defaut, string $sens = 'desc'): array
    {
        return [
            'query' => $query,
            'sort'  => [
                'page'  => $page,
                'query' => $query,
                'tri'   => $query['tri'] ?? $defaut,
                'sens'  => isset($query['tri']) ? $query['sens'] : $sens,
            ],
            'perPage'  => $this->perPage($query),
            'perPages' => self::PAR_PAGE,
        ];
    }

    protected function perPage(array $query): int
    {
        return (int) ($query['parPage'] ?? self::PAR_PAGE_DEFAUT);
    }

    /** Date « AAAA-MM-JJ » qui existe vraiment (2026-02-31 est refusée), sinon ''. */
    private function date(array $source, string $key): string
    {
        $value = $this->text($source, $key);
        $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $d && $d->format('Y-m-d') === $value ? $value : '';
    }
}
