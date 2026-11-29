<?php
declare(strict_types=1);

namespace Controllers;


final class Upload
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function dir(): string
    {
        return __DIR__ . '/../uploads/annonces/';
    }

    public static function save(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException("L'envoi de la photo a échoué.");
        }
        if ($file['size'] > self::MAX_SIZE) {
            throw new \InvalidArgumentException('La photo dépasse 2 Mo.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime])) {
            throw new \InvalidArgumentException('Format non accepté (JPG, PNG ou WebP uniquement).');
        }
        if (!is_dir(self::dir())) {
            mkdir(self::dir(), 0775, true);
        }
        $name = bin2hex(random_bytes(8)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], self::dir() . $name)) {
            throw new \InvalidArgumentException("Impossible d'enregistrer la photo.");
        }
        return $name;
    }

    public static function delete(string $name): void
    {
        if ($name !== '' && basename($name) === $name && is_file(self::dir() . $name)) {
            unlink(self::dir() . $name);
        }
    }
}
