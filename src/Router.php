<?php

namespace App;

use App\Controllers\TaskController;
use App\Controllers\AuthController;

class Router
{
    public function dispatch(): void
    {
        session_start();

        $uri = $_GET['uri'] ?? '/';

        // Messages de succès
        $success = match($_GET['success'] ?? '') {
            'created' => 'Tâche créée avec succès !',
            'updated' => 'Tâche modifiée avec succès !',
            'deleted' => 'Tâche supprimée avec succès !',
            default   => null
        };

        switch ($uri) {

            // ── Accueil ──
            case '/':
                $controller = new TaskController();
                $controller->index($success);
                break;

            // ── Tâches ──
            case 'task-create':
                $controller = new TaskController();
                $controller->create();
                break;

            case 'task-edit':
                $controller = new TaskController();
                $controller->edit();
                break;

            case 'task-delete':
                $controller = new TaskController();
                $controller->delete();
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
