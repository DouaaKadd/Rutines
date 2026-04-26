{{--
    Vista de detall d'una rutina. És la vista clau del projecte perquè és aquí
    on es manifesta la relació M:N entre rutines i exercicis: mostro la llista
    d'exercicis associats accedint a $exercici->pivot->series i ->repeticions  i ofereixo dos formularis:
    un per AFEGIR un exercici (attach) i un per TREURE'L (detach).
--}}
@extends('layouts.app')

@section('title', $rutina->nom . ' - Muscula')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/client-rutines-show.css') }}">
@endsection

@section('content')

    <div class="rutina-detall">
        <section class="portada-seccio">
            <div class="portada-principal">
                <div class="portada-contingut">
                    <span class="portada-distintiu">Resum de rutina</span>
                    <h2 class="portada-titol">{{ $rutina->nom }}</h2>
                    <p class="portada-resum">
                        @if($rutina->resum)
                            {{ $rutina->resum }}
                        @else
                            Sense resum
                        @endif
                    </p>
                    <div class="portada-estadistiques">
                        <div class="xip-estadistica">
                            <span class="material-symbols-outlined">schedule</span>
                            <span>{{ $rutina->duracio }} min</span>
                        </div>
                        <div class="xip-estadistica">
                            <span class="material-symbols-outlined">fitness_center</span>
                            <span>{{ $exercicis->count() }} 
                                @if($exercicis->count() === 1) exercici 
                                @else exercicis 
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="portada-lateral">
                <div>
                    <h3>Tornar al llistat</h3>
                    <p>Consulta totes les teves rutines o continua editant aquesta sessió d'entrenament.</p>
                </div>
                <a href="{{ route('rutines.index') }}" class="boto-tornar">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Tornar
                </a>
            </aside>
        </section>

        <section>
            <div class="capcalera-seccio">
                <h3>Exercicis de la rutina</h3>
                <span class="barra-accent"></span>
            </div>

            @if($exercicis->count() > 0)
                <div class="targeta-exercicis">
                    <div class="table-responsive">
                        <table class="taula-exercicis">
                            <thead>
                                <tr>
                                    <th>Exercici</th>
                                    <th>Categoria</th>
                                    <th>Sèries</th>
                                    <th>Repeticions</th>
                                    <th class="cella-accions">Accions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- $exercicis ve del controlador via $rutina->exercicis (relació belongsToMany).
                                     Pel withPivot('series', 'repeticions') del model puc accedir a $exercici->pivot->series. --}}
                                @foreach($exercicis as $exercici)
                                    <tr>
                                        <td>
                                            <div class="cella-exercici">
                                                <div class="miniatura-exercici">
                                                    {{-- Si l'exercici té imatge pujada per l'admin, la mostro amb Storage::url; si no, una imatge per defecte. --}}
                                                    @if($exercici->imatge)
                                                        <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                                                    @else
                                                        <img src="{{ asset('images/imagengym.jpg') }}" alt="{{ $exercici->nom }}">
                                                    @endif
                                                </div>
                                                <span class="nom-exercici">{{ $exercici->nom }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="xip-categoria">{{ $exercici->categoria->nom }}</span>
                                        </td>
                                        {{-- Aquests dos valors NO viuen a la taula exercicis, viuen a la pivot exercici_rutina. --}}
                                        <td><span class="valor-metrica">{{ $exercici->pivot->series }}</span></td>
                                        <td><span class="valor-metrica">{{ $exercici->pivot->repeticions }}</span></td>
                                        <td class="cella-accions">
                                            {{-- Treure exercici de la rutina. Internament fa $rutina->exercicis()->detach($exercici). --}}
                                            <form method="POST"
                                                  action="{{ route('rutines.treureExercici', [$rutina, $exercici]) }}"
                                                  onsubmit="return confirm('Segur que vols treure aquest exercici?')"
                                                  style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="boto-eliminar">
                                                    <span class="material-symbols-outlined" style="font-size: 1rem;">delete</span>
                                                    Treure
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="estat-buit">
                    Aquesta rutina encara no té exercicis. Afegeix-ne un amb el formulari de sota.
                </div>
            @endif
        </section>

        <section>
            <div class="capcalera-seccio">
                <h3>Afegir exercici</h3>
                <span class="barra-accent"></span>
            </div>

            <div class="targeta-afegir">
                {{-- Form que envia al RutinaController@afegirExercici amb 3 camps: exercici_id, series, repeticions.
                     El controlador agafa aquests valors i fa $rutina->exercicis()->attach($exercici_id, ['series'=>..., 'repeticions'=>...])
                     que crea una fila a la taula pivot exercici_rutina. La rutina ($rutina) ja la sap pel paràmetre de la URL. --}}
                <form method="POST" action="{{ route('rutines.afegirExercici', $rutina) }}">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="exercici_id" class="etiqueta-camp">Exercici</label>
                            <div class="contenidor-seleccio">
                                {{-- name="exercici_id" -> $request->exercici_id al controlador. Aquest valor és la FK que va a la pivot. --}}
                                <select id="exercici_id" name="exercici_id"
                                        class="camp-entrada @error('exercici_id') no-valid @enderror" required>
                                    <option value="">Selecciona un exercici...</option>
                                    {{-- Carrego tots els exercicis amb la categoria precarregada per mostrar el nom de la categoria al desplegable. --}}
                                    @foreach(\App\Models\Exercici::with('categoria')->get() as $ex)
                                        <option value="{{ $ex->id }}">{{ $ex->nom }} ({{ $ex->categoria->nom }})</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('exercici_id')
                                <div class="missatge-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="series" class="etiqueta-camp">Sèries</label>
                            {{-- 'series' i 'repeticions' són atributs propis de la pivot (no dels exercicis ni les rutines).
                                 El controlador els passa com a array al segon paràmetre d'attach(). --}}
                            <input id="series" type="number" name="series" min="1" value="{{ old('series') }}"
                                   placeholder="Ex: 3"
                                   class="camp-entrada @error('series') no-valid @enderror" required>
                            @error('series')
                                <div class="missatge-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="repeticions" class="etiqueta-camp">Repeticions</label>
                            <input id="repeticions" type="number" name="repeticions" min="1" value="{{ old('repeticions') }}"
                                   placeholder="Ex: 10"
                                   class="camp-entrada @error('repeticions') no-valid @enderror" required>
                            @error('repeticions')
                                <div class="missatge-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="boto-afegir-exercici">
                                <span class="material-symbols-outlined">add</span>
                                Afegir a la rutina
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
