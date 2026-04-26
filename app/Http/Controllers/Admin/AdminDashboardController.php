<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Exercici;

/**
 * Controlador del panell d'administració.
 * Mostra una vista general amb totes les categories i tots els exercicis del catàleg,
 * a més d'estadístiques bàsiques.
 */
class AdminDashboardController extends Controller
{
    public function index()
    {
        // Carrego totes les categories per mostrar-les a la taula del panell.
        $categories = Categoria::all();

        // Carrego tots els exercicis.
        // Així a la vista puc fer $exercici->categoria->nom.
        $exercicis = Exercici::with('categoria')->get();

        // Variable per marcar la pàgina activa al navbar.
        $pagina = 'admin-dashboard';

        return view('admin.dashboard', compact('categories', 'exercicis', 'pagina'));
    }
}
