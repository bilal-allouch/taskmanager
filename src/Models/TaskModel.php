<?php

namespace App\Models;

use PDO;

require_once __DIR__ . '/../../config/database.php';

class TaskModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = \Database::getConnection();
    }

    // Récupérer toutes les tâches d'un utilisateur
    public function getAllByUser(int $userId): array
    {
        $sql = "SELECT t.*, c.name as category_name
                FROM tasks t
                LEFT JOIN categories c ON t.category_id = c.id
                WHERE t.user_id = :user_id
                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer une tâche par son id
    public function findById(int $id, int $userId): array|false
    {
        $sql = "SELECT t.*, c.name as category_name
                FROM tasks t
                LEFT JOIN categories c ON t.category_id = c.id
                WHERE t.id = :id AND t.user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id, ':user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer une tâche
    public function create(
        int $userId,
        int $categoryId,
        string $title,
        string $description,
        string $priority,
        string $dueDate
    ): bool {
        $sql = "INSERT INTO tasks
                    (user_id, category_id, title, description, priority, due_date, status)
                VALUES
                    (:user_id, :category_id, :title, :description, :priority, :due_date, 'todo')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id'     => $userId,
            ':category_id' => $categoryId,
            ':title'       => htmlspecialchars($title),
            ':description' => htmlspecialchars($description),
            ':priority'    => $priority,
            ':due_date'    => $dueDate ?: null,
        ]);
    }

    // Modifier une tâche
    public function update(
        int $id,
        int $userId,
        int $categoryId,
        string $title,
        string $description,
        string $priority,
        string $status,
        string $dueDate
    ): bool {
        $sql = "UPDATE tasks SET
                    category_id  = :category_id,
                    title        = :title,
                    description  = :description,
                    priority     = :priority,
                    status       = :status,
                    due_date     = :due_date
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id'          => $id,
            ':user_id'     => $userId,
            ':category_id' => $categoryId,
            ':title'       => htmlspecialchars($title),
            ':description' => htmlspecialchars($description),
            ':priority'    => $priority,
            ':status'      => $status,
            ':due_date'    => $dueDate ?: null,
        ]);
    }

    // Supprimer une tâche
    public function delete(int $id, int $userId): bool
    {
        $sql  = "DELETE FROM tasks WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    // Changer le statut
    public function updateStatus(int $id, int $userId, string $status): bool
    {
        $sql  = "UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status'  => $status,
            ':id'      => $id,
            ':user_id' => $userId,
        ]);
    }

    // Compter les tâches (pour pagination)
    public function countByUser(int $userId): int
    {
        $sql  = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    // Récupérer les tâches avec pagination
    public function getByUserPaginated(int $userId, int $limit, int $offset): array
    {
        $sql = "SELECT t.*, c.name as category_name
                FROM tasks t
                LEFT JOIN categories c ON t.category_id = c.id
                WHERE t.user_id = :user_id
                ORDER BY t.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit',   $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset',  $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
