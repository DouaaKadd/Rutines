<?php

namespace App\Http\Controllers;

use App\Models\Exercici;
use App\Models\Categoria;
use Illuminate\Http\Request;

/**
 * Controlador del catàleg d'exercicis (vista del client).
 */
class ExerciciController extends Controller
{
    public function index(Request $request)
    {
        // Carrego totes les categories per mostrar-les com a botons de filtre a dalt de la pàgina.
        $categories = Categoria::all();

        // Si la URL té el paràmetre ?categoria=X, filtro els exercicis per aquella categoria.
        // Si no, mostro tots els exercicis.
        // Pagino el resultat de 12 en 12 perquè si el catàleg creix la pàgina no es col·lapsi.
        if ($request->has('categoria')) {
            $exercicis = Exercici::where('categoria_id', $request->categoria)
                                  ->orderBy('id')
                                  ->paginate(12);
        } else {
            $exercicis = Exercici::orderBy('id')->paginate(12);
        }

        // Variable per marcar la pàgina activa al navbar.
        $pagina = 'exercicis';

        return view('client.exercicis.index', compact('exercicis', 'categories', 'pagina'));
    }
}
