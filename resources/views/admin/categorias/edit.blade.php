{{--
    Formulari d'edició d'una categoria. Reaprofito el patró del create però
    pre-omplint els camps amb les dades actuals de la categoria. Compto els
    exercicis associats amb $categoria->exercicis()->count() per donar context
    a l'admin amb les cards.
--}}
@extends('layouts.app')

@section('title', 'Editar categoria - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-categorias-edit.css') }}">
@endsection

@section('content')
    @php
        // Faig servir les mateixes icones que a l'index. Aquí l'aplico només a la categoria que estic editant.
        $iconsCategoria = [
            'Braços' => 'fitness_center',
            'Cames' => 'directions_run',
            'Pit' => 'accessibility_new',
            'Esquena' => 'self_improvement',
            'Core' => 'sports_gymnastics',
        ];
        // Si la categoria té icona definida la faig servir, si no, en faig servir una de genèrica.
        if (isset($iconsCategoria[$categoria->nom])) {
            $icona = $iconsCategoria[$categoria->nom];
        } else {
            $icona = 'fitness_center';
        }
    @endphp


    <div class="cat-editar">

        <div class="ce-capcalera">
            <div>
                <span class="ce-etiqueta-superior">Editar categoria</span>
                <div class="ce-fila-titol">
                    <span class="ce-icona-portada">
                        <span class="material-symbols-outlined">{{ $icona }}</span>
                    </span>
                    <h1 class="ce-titol">{{ $categoria->nom }}</h1>
                </div>
                <p class="ce-subtitol">
                    Modifica el nom i la descripció d'aquesta categoria. Els canvis s'aplicaran
                    immediatament a tots els exercicis associats.
                </p>
            </div>
        </div>

        <div class="ce-graella">

            <div class="ce-targeta">
                <h3>Dades de la categoria</h3>

                {{-- Form que envia al CategoriaController@update. La URL inclou {$categoria} perquè Laravel sàpiga
                     quina categoria estic actualitzant . --}}
                <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}">
                    @csrf
                    {{-- @method('PUT') afegeix un camp ocult  perquè el form simuli un PUT.
                         Cal perquè els navegadors només envien GET o POST , però REST espera PUT per actualitzar. --}}
                    @method('PUT')

                    <div class="ce-camp">
                        <label for="nom" class="ce-etiqueta">Nom de la categoria</label>
                        {{-- old('nom', $categoria->nom): si la validació falla, recupera el que havia escrit l'usuari.
                             Si és la primera càrrega de la pàgina, mostra el valor actual de la BD . --}}
                        <input id="nom" type="text" name="nom"
                               value="{{ old('nom', $categoria->nom) }}"
                               placeholder="Ex: Braços, Cames..."
                               class="ce-entrada @error('nom') no-valid @enderror" required>
                        @error('nom')
                            <div class="ce-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ce-camp">
                        <label for="descripcio" class="ce-etiqueta">Descripció</label>
                        <textarea id="descripcio" name="descripcio" rows="5"
                                  placeholder="Descriu breument aquesta categoria..."
                                  class="ce-entrada @error('descripcio') no-valid @enderror"
                                  required style="resize: vertical;">{{ old('descripcio', $categoria->descripcio) }}</textarea>
                        @error('descripcio')
                            <div class="ce-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ce-accions">
                        <a href="{{ route('admin.categorias.show', $categoria) }}" class="ce-boto-contorn">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Tornar
                        </a>
                        <button type="submit" class="ce-boto-primari">
                            <span class="material-symbols-outlined">save</span>
                            Guardar canvis
                        </button>
                    </div>
                </form>
            </div>

            <aside>
                <div class="ce-targeta">
                    <h3>Informació</h3>
                    <ul class="ce-llista-info">
                        <li>
                            <span class="ce-clau-info">ID</span>
                            {{-- str_pad omple l'ID amb zeros per l'esquerra fins a tenir 3 dígits.
                                 Així ID=1 es mostra com 001, ID=42 com 042, etc. --}}
                            <span class="ce-valor-info">#CAT-{{ str_pad($categoria->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </li>
                        <li>
                            <span class="ce-clau-info">Exercicis</span>
                            <span class="ce-valor-info primari">{{ $categoria->exercicis()->count() }}</span>
                        </li>
                        <li>
                            <span class="ce-clau-info">Creada</span>
                            <span class="ce-valor-info">
                                @if($categoria->created_at)
                                    {{ $categoria->created_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="ce-clau-info">Actualitzada</span>
                            <span class="ce-valor-info">
                                @if($categoria->updated_at)
                                    {{ $categoria->updated_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="ce-destacat">
                    <p class="destacat-etiqueta">Consell</p>
                    <p>Un nom curt i clar ajuda els usuaris a identificar ràpidament la categoria a la llista d'exercicis.</p>
                    <span class="material-symbols-outlined destacat-icona">lightbulb</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
