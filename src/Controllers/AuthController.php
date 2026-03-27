<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    // ── Page Connexion ──
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
            return;
        }

        $this->render('login.twig.html', ['title' => 'Connexion']);
    }

    // ── Traitement Connexion ──
    private function handleLogin(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        // Validation basique
        if (empty($email) || empty($password)) {
            $this->render('login.twig.html', [
                'title' => 'Connexion',
                'error' => 'Veuillez remplir tous les champs.'
            ]);
            return;
        }

        // Chercher l'utilisateur
        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->render('login.twig.html', [
                'title' => 'Connexion',
                'error' => 'Email ou mot de passe incorrect.'
            ]);
            return;
        }

        // Créer la session
        session_start();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['first_name'];
        $_SESSION['user_role'] = $user['role'];

        // Cookie "Se souvenir de moi" (30 jours)
        if ($remember) {
            setcookie('user_email', $email, time() + (30 * 24 * 60 * 60), '/');
        }

        // Redirection vers accueil
        header('Location: /');
        exit;
    }

    // ── Page Inscription ──
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRegister();
            return;
        }

        $this->render('register.twig.html', ['title' => 'Inscription']);
    }

    // ── Traitement Inscription ──
    private function handleRegister(): void
    {
        $firstName       = trim($_POST['first_name'] ?? '');
        $lastName        = trim($_POST['last_name'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validation des champs vides
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Veuillez remplir tous les champs.'
            ]);
            return;
        }

        // Validation email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Adresse email invalide.'
            ]);
            return;
        }

        // Validation mot de passe
        if (strlen($password) < 8) {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ]);
            return;
        }

        // Confirmation mot de passe
        if ($password !== $confirmPassword) {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Les mots de passe ne correspondent pas.'
            ]);
            return;
        }

        // Email déjà utilisé
        if ($this->userModel->emailExists($email)) {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Cette adresse email est déjà utilisée.'
            ]);
            return;
        }

        // Créer l'utilisateur
        $created = $this->userModel->create($firstName, $lastName, $email, $password);

        if ($created) {
            $this->render('register.twig.html', [
                'title'   => 'Inscription',
                'success' => 'Compte créé avec succès ! Vous pouvez vous connecter.'
            ]);
        } else {
            $this->render('register.twig.html', [
                'title' => 'Inscription',
                'error' => 'Une erreur est survenue. Veuillez réessayer.'
            ]);
        }
    }

    // ── Déconnexion ──
    public function logout(): void
    {
        session_start();
        session_destroy();
        setcookie('user_email', '', time() - 3600, '/');
        header('Location: /?uri=login');
        exit;
    }
}
