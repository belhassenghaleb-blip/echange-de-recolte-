<?php
declare(strict_types=1);

namespace Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;

/** Génère un PDF avec Dompdf et l'envoie en téléchargement. */
final class Pdf
{
    /** Vrai si Dompdf est installé (« composer install » a été lancé). */
    public static function available(): bool
    {
        return class_exists(Dompdf::class);
    }

    /** Date et heure de génération, à l'heure de Tunis (ex. « 06/12/2026 à 21:57 »). */
    public static function generatedAt(): string
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Africa/Tunis')))->format('d/m/Y à H:i');
    }

    /**
     * @param string $html        page HTML complète (déjà échappée avec e())
     * @param string $filename    nom du fichier : lettres, chiffres, tirets + « .pdf »
     * @param string $orientation 'portrait' ou 'landscape'
     */
    public static function download(string $html, string $filename, string $orientation = 'portrait'): never
    {
        $root = realpath(__DIR__ . '/..'); // dossier du projet

        $options = new Options();
        $options->setIsRemoteEnabled(false);          // aucune image/feuille de style chargée depuis Internet
        $options->setIsJavascriptEnabled(false);      // pas de JavaScript dans le PDF
        $options->setAllowedProtocols(['file://']);   // seulement des fichiers locaux…
        $options->setChroot([$root]);                 // …et seulement dans le dossier du projet
        $options->setDefaultFont('DejaVu Sans');      // police avec tous les accents

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', $orientation === 'landscape' ? 'landscape' : 'portrait');
        $dompdf->render();
        $pdf = (string) $dompdf->output();

        // Téléchargement : le navigateur enregistre le fichier au lieu de l'ouvrir dans la page
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, no-store');
        echo $pdf;
        exit;
    }
}
