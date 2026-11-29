<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/config.php';                 
require __DIR__ . '/Controllers/helpers.php';

// Chargement automatique : Models\Annonce -> Models/Annonce.php ; Controllers\FrontOffice\X -> Controllers/FrontOffice/X.php
spl_autoload_register(static function (string $class): void {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$routes = require __DIR__ . '/Controllers/routes.php';
$page = (string) ($_GET['page'] ?? 'annonces');

if (!isset($routes[$page])) {
    (new Controllers\FrontOffice\ErrorController())->notFound();
    exit;
}

[$controller, $method] = $routes[$page];

try {
    (new $controller())->$method();
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo config('debug') ? '<pre>' . e((string) $e) . '</pre>' : 'Une erreur est survenue.';
}
