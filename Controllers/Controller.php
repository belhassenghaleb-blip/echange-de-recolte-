<?php
declare(strict_types=1);

namespace Controllers;

use Controllers\FrontOffice\ErrorController;


abstract class Controller
{
    
    protected function render(string $office, string $view, array $vars = []): void
    {
        extract($vars, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/../Views/' . $office . '/pages/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/' . $office . '/layout.php';
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }


    protected function requirePost(): void
    {
        if (!$this->isPost()) {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }
        verify_csrf();
    }

    protected function abort404(): never
    {
        (new ErrorController())->notFound();
        exit;
    }

    protected function abort403(): never
    {
        (new ErrorController())->forbidden();
        exit;
    }

  
    protected function id(array $source, string $key = 'id'): int
    {
        return (int) ($source[$key] ?? 0);
    }
}
