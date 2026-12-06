<?php
declare(strict_types=1);

namespace Controllers;


final class Upload
{
    private const MAX_SIZE = 5 * 1024 * 1024;
    // Type MIME réel (détecté par finfo) => extension du fichier enregistré
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    // Extensions acceptées dans le nom envoyé par l'utilisateur
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function dir(): string
    {
        return __DIR__ . '/../uploads/annonces/';
    }

    public static function save(array $file): string
    {
        // 1. Code d'erreur PHP : un message clair pour chaque cas
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException(self::errorMessage($error));
        }

        // 2. Le fichier doit vraiment venir d'un formulaire d'upload (pas d'un chemin inventé)
        $tmp = $file['tmp_name'] ?? '';
        if (!is_string($tmp) || !is_uploaded_file($tmp)) {
            throw new \InvalidArgumentException("L'envoi de la photo a échoué.");
        }

        // 3. Taille maximale
        if (!is_int($file['size'] ?? null) || $file['size'] > self::MAX_SIZE || filesize($tmp) > self::MAX_SIZE) {
            throw new \InvalidArgumentException('La photo dépasse 5 Mo.');
        }

        // 4. Extension du nom envoyé : doit être dans la liste autorisée
        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($extension, self::EXTENSIONS, true)) {
            throw new \InvalidArgumentException('Format non accepté (JPG, PNG ou WebP uniquement).');
        }

        // 5. Vrai type MIME, lu dans le contenu du fichier (pas dans son nom)
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!is_string($mime) || !isset(self::TYPES[$mime]) || getimagesize($tmp) === false) {
            throw new \InvalidArgumentException('Format non accepté (JPG, PNG ou WebP uniquement).');
        }
        if (!is_dir(self::dir())) {
            mkdir(self::dir(), 0775, true);
        }
        // 6. Nom aléatoire + extension déduite du type MIME détecté (jamais du nom envoyé)
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($tmp, self::dir() . $name)) {
            throw new \InvalidArgumentException("Impossible d'enregistrer la photo.");
        }
        return $name;
    }

    /**
     * Vrai si $name est un simple nom de fichier du dossier uploads/annonces (protection path traversal).
     * basename() retire tout chemin : "../config.php" devient "config.php", donc différent => refusé.
     * Un nom qui commence par un point (.htaccess, .gitkeep) est aussi refusé.
     */
    public static function isSafeName(string $name): bool
    {
        return $name !== '' && basename($name) === $name && $name[0] !== '.';
    }

    /** Chemin complet de la photo sur le disque, ou null si le nom est refusé ou si le fichier n'existe pas. */
    public static function path(string $name): ?string
    {
        if (!self::isSafeName($name)) {
            return null;
        }
        $path = realpath(self::dir() . $name); // chemin réel, sans « .. »
        return $path !== false && is_file($path) ? $path : null;
    }

    /** Supprime une photo, uniquement si son nom est un simple nom de fichier du dossier uploads/annonces. */
    public static function delete(string $name): void
    {
        $path = self::path($name);
        if ($path !== null) {
            unlink($path);
        }
    }

    private static function errorMessage(mixed $error): string
    {
        return match ($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La photo dépasse la taille autorisée (5 Mo).',
            UPLOAD_ERR_PARTIAL    => "La photo n'a été envoyée qu'en partie. Réessayez.",
            UPLOAD_ERR_NO_FILE    => "Aucune photo n'a été envoyée.",
            UPLOAD_ERR_NO_TMP_DIR => 'Erreur serveur : dossier temporaire manquant.',
            UPLOAD_ERR_CANT_WRITE => "Erreur serveur : impossible d'écrire la photo sur le disque.",
            UPLOAD_ERR_EXTENSION  => "L'envoi de la photo a été bloqué par le serveur.",
            default               => "L'envoi de la photo a échoué.",
        };
    }
}
