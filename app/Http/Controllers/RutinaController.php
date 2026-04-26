<?php

namespace App\Http\Controllers;

use App\Models\Exercici;
use App\Models\Rutina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de les rutines del client.
 *
 * És el controlador més extens del projecte perquè a part del CRUD habitual,
 * gestiona la relació M:N entre rutines i exercicis (afegir/treure exercicis d'una rutina).
 *
 * Tots els mètodes que treballen amb una rutina concreta comproven que pertanyi
 * al client autenticat, per evitar que ningú vegi rutines d'altres usuaris.
 */
class RutinaController extends Controller
{
    
    public function index()
    {
        // Gràcies a la relació 1:N entre Client i Rutina, només obtinc les rutines
        // de l'usuari connectat. Així no cal cap filtre extra al where.
        $rutines = Auth::user()->client->rutinas;

        $pagina = 'rutines';

        return view('client.rutines.index', compact('rutines', 'pagina'));
    }

   
    public function create()
    {
        // Carrego tots els exercicis per si l'usuari els necessita al formulari.
        $exercicis = Exercici::all();

        $pagina = 'rutines';

        return view('client.rutines.create', compact('exercicis', 'pagina'));
    }

    public function store(Request $request)
    {
        // Valido els camps del formulari amb les regles que demano (com explica la teoria).
        $request->validate([
            'nom' => 'required|string|max:255',
            'resum' => 'nullable|string',
            'duracio' => 'required|integer|min:1',
        ]);

        // Faig el create directament des del client autenticat per assegurar-me
        // que el client_id es posa correctament .
        $rutina = Auth::user()->client->rutinas()->create(
            $request->only('nom', 'resum', 'duracio')
        );

        // Després de crear, redirigeixo al detall perquè l'usuari ja pugui afegir-hi exercicis.
        return redirect()->route('rutines.show', $rutina);
    }

    
    public function show(Rutina $rutina)
    {
        /* Comprovació de seguretat: si la rutina no és del client autenticat,
         el redirigeixo a la seva llista. Així evito que vegi rutines d'altres usuaris. */
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        // Carrego els exercicis de la rutina.
        // Així a la vista puc fer $exercici->categoria->nom.
        $exercicis = $rutina->exercicis()->with('categoria')->get();

        $pagina = 'rutines';

        return view('client.rutines.show', compact('rutina', 'exercicis', 'pagina'));
    }

    /**
     * Mostra el formulari per editar una rutina.
     */
    public function edit(Rutina $rutina)
    {
        // Mateixa comprovació de seguretat que al show.
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        $exercicis = Exercici::all();

        $pagina = 'rutines';

        return view('client.rutines.edit', compact('rutina', 'exercicis', 'pagina'));
    }

    /**
     * Guarda els canvis d'una rutina existent.
     */
    public function update(Request $request, Rutina $rutina)
    {
        // Sempre comprovo qui es l'usuari abans de modificar.
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'resum' => 'nullable|string',
            'duracio' => 'required|integer|min:1',
        ]);

        $rutina->update($request->only('nom', 'resum', 'duracio'));

        return redirect()->route('rutines.show', $rutina);
    }

    /**
     * Elimina una rutina.
     */
    public function destroy(Rutina $rutina)
    {
        // Comprovació de l'usuari abans d'eliminar.
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        /* Quan s'esborra la rutina, gràcies a onDelete cascade a la migració,
         s'esborren automàticament les seves entrades a la taula pivot exercici_rutina. */
        $rutina->delete();

        return redirect()->route('rutines.index');
    }

    /**
     * "Reserva" un exercici a la rutina afegint un registre a la taula pivot M:N.
     * Aquest és el mètode clau de la relació M:N del projecte.
     */
    public function afegirExercici(Request $request, Rutina $rutina)
    {
        // Comprovo que la rutina sigui del client autenticat abans de tocar-la.
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        // Valido els camps del formulari, incloent els atributs extres del pivot (sèries i repeticions).
        $request->validate([
            'exercici_id' => 'required|exists:exercicis,id',
            'series' => 'required|integer|min:1',
            'repeticions' => 'required|integer|min:1',
        ]);

        // Faig servir attach() per afegir l'exercici a la taula pivot.
        // El segon paràmetre permet passar els atributs extres (series i repeticions)
       
        $rutina->exercicis()->attach($request->exercici_id, [
            'series' => $request->series,
            'repeticions' => $request->repeticions,
        ]);

        return redirect()->route('rutines.show', $rutina);
    }

    /**
     * Treu un exercici de la rutina (sense esborrar-lo del catàleg).
     */
    public function treureExercici(Rutina $rutina, Exercici $exercici)
    {
        // Comprovació d'autoria.
        if ($rutina->client_id !== Auth::user()->client->id) {
            return redirect()->route('rutines.index');
        }

        // detach() elimina només l'entrada de la taula pivot.
        // L'exercici segueix existint al catàleg i a altres rutines que el continguin.
        $rutina->exercicis()->detach($exercici->id);

        return redirect()->route('rutines.show', $rutina);
    }
}
