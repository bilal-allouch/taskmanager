<?php

namespace App\Controllers;

class TaskController extends BaseController
{
    public function index(): void
    {
        $this->render('home.twig.html', [
            'title' => 'TaskManager - Accueil',
            'message' => 'Bienvenue sur TaskManager !'
        ]);
    }
}
