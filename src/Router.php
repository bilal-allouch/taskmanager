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
            case '/':
                $controller = new TaskController();
                $controller->index();
                break;

            case 'login':
                $controller = new AuthController();
                $controller->login();
                break;

            case 'register':
                $controller = new AuthController();
                $controller->register();
                break;

            default:
                http_response_code(404);
                echo '404 - Page non trouvée';
                break;
        }
    }
}
