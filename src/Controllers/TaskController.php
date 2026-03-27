<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\CategoryModel;

class TaskController extends BaseController
{
    private TaskModel $taskModel;

    public function __construct()
    {
        parent::__construct();
        $this->taskModel = new TaskModel();
    }

    // Vérifier si l'utilisateur est connecté
    private function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /?uri=login');
            exit;
        }
    }

    // Page accueil — liste des tâches
    public function index(?string $success = null): void
    {
        $this->requireAuth();

        $userId      = $_SESSION['user_id'];
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $limit       = 5;
        $offset      = ($currentPage - 1) * $limit;

        $totalTasks  = $this->taskModel->countByUser($userId);
        $totalPages  = (int)ceil($totalTasks / $limit);
        $tasks       = $this->taskModel->getByUserPaginated($userId, $limit, $offset);

        $this->render('home.twig.html', [
            'title'        => 'Mes Tâches',
            'user_name'    => $_SESSION['user_name'],
            'tasks'        => $tasks,
            'current_page' => $currentPage,
            'total_pages'  => $totalPages,
        ]);
    }

    // Page créer une tâche
    public function create(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCreate();
            return;
        }

        $categories = $this->getCategories();

        $this->render('task-create.twig.html', [
            'title'      => 'Nouvelle Tâche',
            'categories' => $categories,
        ]);
    }

    // Traitement création
    private function handleCreate(): void
    {
        $userId      = $_SESSION['user_id'];
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $priority    = $_POST['priority'] ?? 'medium';
        $dueDate     = $_POST['due_date'] ?? '';

        if (empty($title) || $categoryId === 0) {
            $this->render('task-create.twig.html', [
                'title'      => 'Nouvelle Tâche',
                'categories' => $this->getCategories(),
                'error'      => 'Le titre et la catégorie sont obligatoires.',
            ]);
            return;
        }

        $created = $this->taskModel->create(
            $userId, $categoryId, $title, $description, $priority, $dueDate
        );

        if ($created) {
            header('Location: /?success=created');
            exit;
        }

        $this->render('task-create.twig.html', [
            'title'      => 'Nouvelle Tâche',
            'categories' => $this->getCategories(),
            'error'      => 'Erreur lors de la création.',
        ]);
    }

    // Page modifier une tâche
    public function edit(): void
    {
        $this->requireAuth();

        $id     = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'];
        $task   = $this->taskModel->findById($id, $userId);

        if (!$task) {
            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleEdit($id, $userId);
            return;
        }

        $this->render('task-edit.twig.html', [
            'title'      => 'Modifier la Tâche',
            'task'       => $task,
            'categories' => $this->getCategories(),
        ]);
    }

    // Traitement modification
    private function handleEdit(int $id, int $userId): void
    {
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $priority    = $_POST['priority'] ?? 'medium';
        $status      = $_POST['status'] ?? 'todo';
        $dueDate     = $_POST['due_date'] ?? '';

        if (empty($title) || $categoryId === 0) {
            $task = $this->taskModel->findById($id, $userId);
            $this->render('task-edit.twig.html', [
                'title'      => 'Modifier la Tâche',
                'task'       => $task,
                'categories' => $this->getCategories(),
                'error'      => 'Le titre et la catégorie sont obligatoires.',
            ]);
            return;
        }

        $updated = $this->taskModel->update(
            $id, $userId, $categoryId, $title, $description, $priority, $status, $dueDate
        );

        if ($updated) {
            header('Location: /?success=updated');
            exit;
        }

        $task = $this->taskModel->findById($id, $userId);
        $this->render('task-edit.twig.html', [
            'title'      => 'Modifier la Tâche',
            'task'       => $task,
            'categories' => $this->getCategories(),
            'error'      => 'Erreur lors de la modification.',
        ]);
    }

    // Supprimer une tâche
    public function delete(): void
    {
        $this->requireAuth();

        $id     = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'];

        $this->taskModel->delete($id, $userId);

        header('Location: /?success=deleted');
        exit;
    }

    // Récupérer les catégories
    private function getCategories(): array
    {
        require_once __DIR__ . '/../../config/database.php';
        $db   = \Database::getConnection();
        $stmt = $db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
