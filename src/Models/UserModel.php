<?php

namespace App\Models;

use PDO;

require_once __DIR__ . '/../../config/database.php';

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = \Database::getConnection();
    }

    // Créer un nouvel utilisateur
    public function create(string $firstName, string $lastName, string $email, string $password): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (first_name, last_name, email, password, role)
                VALUES (:first_name, :last_name, :email, :password, 'user')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':first_name' => htmlspecialchars($firstName),
            ':last_name'  => htmlspecialchars($lastName),
            ':email'      => $email,
            ':password'   => $hashedPassword,
        ]);
    }

    // Trouver un utilisateur par email
    public function findByEmail(string $email): array|false
    {
        $sql  = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Vérifier le mot de passe
    public function verifyPassword(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }

    // Vérifier si email existe déjà
    public function emailExists(string $email): bool
    {
        $sql  = "SELECT COUNT(*) FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetchColumn() > 0;
    }

    // Trouver un utilisateur par id
    public function findById(int $id): array|false
    {
        $sql  = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
