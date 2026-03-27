<?php

namespace App;

use App\Controllers\TaskController;
use App\Controllers\AuthController;

class Router
{
    public function dispatch(): void
    {
        $uri = $_GET['uri'] ?? '/';

        switch ($uri) {

            // ── Accueil ──
            case '/':
                $controller = new TaskController();
                $controller->index();
                break;

            // ── Authentification ──
            case 'login':
                $controller = new AuthController();
                $controller->login();
                break;

            case 'register':
                $controller = new AuthController();
                $controller->register();
                break;

            case 'logout':
                $controller = new AuthController();
                $controller->logout();
                break;

            // ── 404 ──
            default:
                http_response_code(404);
                echo '404 - Page non trouvée';
                break;
        }
    }
}
