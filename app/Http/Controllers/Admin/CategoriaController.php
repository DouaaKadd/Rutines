<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

/**
 * Controlador d'administració de categories.
 */
class CategoriaController extends Controller
{
    /**
     * Llistat de totes les categories.
     */
    public function index()
    {
        /* Faig servir withCount per saber quants exercicis té cada categoria
         sense fer una query extra per cada fila .
         A la vista accedeixo amb $categoria->exercicis_count.*/

        $categories = Categoria::withCount('exercicis')->get();
        $pagina = 'categorias';
        return view('admin.categorias.index', compact('categories', 'pagina'));
    }

    /**
     * Mostra el formulari de creació d'una nova categoria.
     */
    public function create()
    {
        $pagina = 'categorias';
        return view('admin.categorias.create', compact('pagina'));
    }

    /**
     * Guarda una nova categoria a la BD.
     */
    public function store(Request $request)
    {
        // Valido els camps amb les regles que demano.
        $request->validate([
            'nom' => 'required|string|max:255',
            'descripcio' => 'required|string',
        ]);

        // Faig el create amb only() per agafar només els camps que vull.
        Categoria::create($request->only('nom', 'descripcio'));

        return redirect()->route('admin.categorias.index');
    }

    /**
     * Mostra el detall d'una categoria.
     */
    public function show(Categoria $categoria)
    {
        $pagina = 'categorias';
        return view('admin.categorias.show', compact('categoria', 'pagina'));
    }

    /**
     * Mostra el formulari d'edició d'una categoria existent.
     */
    public function edit(Categoria $categoria)
    {
        $pagina = 'categorias';
        return view('admin.categorias.edit', compact('categoria', 'pagina'));
    }

    /**
     * Guarda els canvis d'una categoria.
     */
    public function update(Request $request, Categoria $categoria)
    {
        // Mateixa validació que al store.
        $request->validate([
            'nom' => 'required|string|max:255',
            'descripcio' => 'required|string',
        ]);

        $categoria->update($request->only('nom', 'descripcio'));

        return redirect()->route('admin.categorias.index');
    }

    /**
     * Elimina una categoria.
     */
    public function destroy(Categoria $categoria)
    {
        /* Quan s'elimina la categoria, gràcies a onDelete cascade a la migració,
        /s'esborren també tots els exercicis associats. I per la mateixa raó,
        / s'esborren les entrades de la taula pivot exercici_rutina d'aquells exercicis.*/
        
        $categoria->delete();

        return redirect()->route('admin.categorias.index');
    }
}
