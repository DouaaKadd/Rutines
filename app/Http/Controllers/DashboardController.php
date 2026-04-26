<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador del dashboard del client.
 * S'encarrega de mostrar la pàgina d'inici un cop l'usuari ha iniciat sessió.
 */
class DashboardController extends Controller
{
    public function index()
    {
        // Si l'usuari connectat és l'admin, no l'envio al dashboard del client:
        // el redirigeixo directament al seu panell d'administració.
        // Així cada tipus d'usuari només veu la seva interfície.
        if (Auth::user()->email === 'admin@admin.cat') {
            return redirect()->route('admin.dashboard');
        }

        // Carrego totes les categories per mostrar-les com a accés ràpid al dashboard.
        $categories = Categoria::all();

        // Obtinc només les rutines del client autenticat (relació 1:N entre Client i Rutina).
        $rutines = Auth::user()->client->rutinas;

        // Variable que faig servir al navbar per marcar quina pàgina està activa.
        $pagina = 'dashboard';

        // Passo les dades a la vista amb compact.
        return view('client.dashboard', compact('categories', 'rutines', 'pagina'));
    }
}
