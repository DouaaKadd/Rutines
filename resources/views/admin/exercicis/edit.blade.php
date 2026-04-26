{{--
    Formulari d'edició d'un exercici.
--}}
@extends('layouts.app')

@section('title', 'Editar exercici - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-exercicis-edit.css') }}">
@endsection

@section('content')

    <div class="ex-editar">

        <div class="ee-capcalera">
            <div>
                <span class="ee-etiqueta-superior">Editar exercici</span>
                <h1 class="ee-titol">{{ $exercici->nom }}</h1>
                <p class="ee-subtitol">
                    Modifica les dades d'aquest exercici. Els canvis afectaran totes les rutines
                    que l'incloguin.
                </p>
            </div>
        </div>

        <div class="ee-graella">

            <div class="ee-targeta">
                <h3>Dades de l'exercici</h3>

                {{-- Form que envia 4 camps al ExerciciController@update: nom, categoria_id, descripcio i imatge.
                     L'exercici concret s'identifica via {$exercici} a la URL --}}
                <form method="POST" action="{{ route('admin.exercicis.update', $exercici) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="ee-camp">
                        <label for="nom" class="ee-etiqueta">Nom de l'exercici</label>
                        {{-- old('nom', $exercici->nom): primer cop mostra el valor de la BD; si la validació falla, mostra el que va escriure l'usuari. --}}
                        <input id="nom" type="text" name="nom"
                               value="{{ old('nom', $exercici->nom) }}"
                               placeholder="Ex: Press militar amb barra"
                               class="ee-entrada @error('nom') no-valid @enderror" required>
                        @error('nom')
                            <div class="ee-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ee-camp">
                        <label for="categoria_id" class="ee-etiqueta">Categoria</label>
                        <div class="ee-contenidor-seleccio">
                            <select id="categoria_id" name="categoria_id"
                                    class="ee-entrada @error('categoria_id') no-valid @enderror" required>
                                @foreach($categories as $categoria)
                                    {{-- Marco com a 'selected' la categoria actual de l'exercici, o la que va triar l'usuari si va fallar la validació. --}}
                                    <option value="{{ $categoria->id }}"
                                            @if(old('categoria_id', $exercici->categoria_id) == $categoria->id) selected @endif>
                                        {{ $categoria->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('categoria_id')
                            <div class="ee-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ee-camp">
                        <label for="descripcio" class="ee-etiqueta">Descripció</label>
                        <textarea id="descripcio" name="descripcio" rows="5"
                                  placeholder="Descriu l'exercici, tècnica, precaucions..."
                                  class="ee-entrada @error('descripcio') no-valid @enderror"
                                  required style="resize: vertical;">{{ old('descripcio', $exercici->descripcio) }}</textarea>
                        @error('descripcio')
                            <div class="ee-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ee-camp">
                        <label for="imatge" class="ee-etiqueta">Imatge</label>
                        <div class="ee-fitxer">
                            <div class="ee-imatge-previa">
                                @if($exercici->imatge)
                                    <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                                @else
                                    <span class="material-symbols-outlined">image</span>
                                @endif
                            </div>
                            <div class="ee-fitxer-meta">
                                <p>
                                    @if($exercici->imatge)
                                        Substitueix la imatge actual (opcional)
                                    @else
                                        Afegeix una imatge (opcional)
                                    @endif
                                </p>
                                <input id="imatge" type="file" name="imatge"
                                       class="ee-fitxer-entrada @error('imatge') no-valid @enderror"
                                       accept="image/*">
                            </div>
                        </div>
                        @error('imatge')
                            <div class="ee-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ee-accions">
                        <a href="{{ route('admin.exercicis.show', $exercici) }}" class="ee-boto-contorn">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Tornar
                        </a>
                        <button type="submit" class="ee-boto-primari">
                            <span class="material-symbols-outlined">save</span>
                            Guardar canvis
                        </button>
                    </div>
                </form>
            </div>

            <aside>
                <div class="ee-targeta">
                    <h3>Informació</h3>
                    <ul class="ee-llista-info">
                        <li>
                            <span class="ee-clau-info">ID</span>
                            {{-- str_pad omple l'ID amb zeros per l'esquerra fins a 3 dígits (1 -> 001, 42 -> 042). Format visual. --}}
                            <span class="ee-valor-info">#EX-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </li>
                        <li>
                            <span class="ee-clau-info">Categoria actual</span>
                            <span class="ee-valor-info primari">{{ $exercici->categoria->nom }}</span>
                        </li>
                        <li>
                            <span class="ee-clau-info">Té imatge</span>
                            <span class="ee-valor-info">
                                @if($exercici->imatge)
                                    Sí
                                @else
                                    No
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="ee-clau-info">Creat</span>
                            <span class="ee-valor-info">
                                @if($exercici->created_at)
                                    {{ $exercici->created_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="ee-clau-info">Actualitzat</span>
                            <span class="ee-valor-info">
                                @if($exercici->updated_at)
                                    {{ $exercici->updated_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="ee-destacat">
                    <p class="destacat-etiqueta">Consell</p>
                    <p>Una imatge nítida i una descripció detallada ajuden els usuaris a executar correctament l'exercici.</p>
                    <span class="material-symbols-outlined destacat-icona">lightbulb</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
