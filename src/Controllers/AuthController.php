<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login(): void
    {
        $this->render('login.twig.html', [
            'title' => 'Connexion'
        ]);
    }

    public function register(): void
    {
        $this->render('register.twig.html', [
            'title' => 'Inscription'
        ]);
    }
}
