<?php
declare(strict_types=1);

namespace Controllers\FrontOffice;

use Controllers\Controller;

final class ErrorController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        $this->render('FrontOffice', 'erreur', [
            'title' => 'Page introuvable', 'currentPage' => '',
            'code' => 404, 'message' => "Cette page n'existe pas ou n'est plus disponible.",
        ]);
    }

    public function forbidden(): void
    {
        http_response_code(403);
        $this->render('FrontOffice', 'erreur', [
            'title' => 'Accès refusé', 'currentPage' => '',
            'code' => 403, 'message' => "Vous n'avez pas le droit d'accéder à cette page.",
        ]);
    }
}
