<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Exercici;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controlador d'administració d'exercicis.
 */
class ExerciciController extends Controller
{
    /**
     * Llistat de tots els exercicis amb la seva categoria.
     */
    public function index()
    {
        $exercicis = Exercici::with('categoria')->get();
        $pagina = 'admin-exercicis';
        return view('admin.exercicis.index', compact('exercicis', 'pagina'));
    }

    /**
     * Mostra el formulari de creació amb el desplegable de categories.
     */
    public function create()
    {
        // Carrego totes les categories per omplir el select del formulari.
        $categories = Categoria::all();
        $pagina = 'admin-exercicis';
        return view('admin.exercicis.create', compact('categories', 'pagina'));
    }

    /**
     * Guarda un nou exercici (amb imatge opcional).
     */
    public function store(Request $request)
    {
        // Validació dels camps. La regla "exists" comprova que la categoria existeixi a la BD.
        // La regla "image" comprova que el fitxer pujat sigui una imatge i max:2048 limita la mida a 2 MB.
        $request->validate([
            'nom' => 'required|string|max:255',
            'descripcio' => 'required|string',
            'categoria_id' => 'required|exists:categorias,id',
            'imatge' => 'nullable|image|max:2048',
        ]);

        // Agafo només els camps que vull guardar ( la imatge encara no).
        $data = $request->only('nom', 'descripcio', 'categoria_id');

        /* Si l'usuari ha pujat una imatge, la deso al disc public/storage/exercicis/
         amb Storage::put. Aquest mètode em retorna el camí relatiu (ex: "exercicis/abc.jpg")
         que és el que guardo a la columna imatge de la BD.*/

        if ($request->hasFile('imatge')) {
            $data['imatge'] = Storage::put('exercicis', $request->imatge);
        }

        Exercici::create($data);

        return redirect()->route('admin.exercicis.index');
    }

    /**
     * Mostra el detall d'un exercici.
     */
    public function show(Exercici $exercici)
    {
        $pagina = 'admin-exercicis';
        return view('admin.exercicis.show', compact('exercici', 'pagina'));
    }

    /**
     * Mostra el formulari d'edició amb totes les categories disponibles.
     */
    public function edit(Exercici $exercici)
    {
        $categories = Categoria::all();
        $pagina = 'admin-exercicis';
        return view('admin.exercicis.edit', compact('exercici', 'categories', 'pagina'));
    }

    /**
     * Guarda els canvis d'un exercici.
     * Si es puja una imatge nova, esborra l'antiga del disc per no deixar fitxers sense sentit.
     */
    public function update(Request $request, Exercici $exercici)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'descripcio' => 'required|string',
            'categoria_id' => 'required|exists:categorias,id',
            'imatge' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('nom', 'descripcio', 'categoria_id');

        if ($request->hasFile('imatge')) {
            // Si l'exercici ja tenia imatge, la borro del disc abans de pujar-ne una de nova.
            if ($exercici->imatge) {
                Storage::delete($exercici->imatge);
            }
            $data['imatge'] = Storage::put('exercicis', $request->imatge);
        }

        $exercici->update($data);

        return redirect()->route('admin.exercicis.index');
    }

    /**
     * Elimina un exercici i la seva imatge associada.
     */
    public function destroy(Exercici $exercici)
    {
        // Abans d'esborrar el registre, esborro la imatge del disc.
        if ($exercici->imatge) {
            Storage::delete($exercici->imatge);
        }

        /* Per onDelete cascade a la migració, en esborrar l'exercici
         s'esborren també les seves entrades a la taula pivot M:N.*/
        $exercici->delete();

        return redirect()->route('admin.exercicis.index');
    }
}
