<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec le sélecteur de mode
     */
    public function index()
    {
        return Inertia::render('Home');
    }
}
