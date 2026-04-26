{{--
    Formulari per crear una categoria nova. Només l'admin pot accedir-hi
    (ruta protegida pel middleware admin). 
--}}
@extends('layouts.app')

@section('title', 'Crear categoria - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-categorias-create.css') }}">
@endsection

@section('content')

    <div class="cat-crear">

        <div class="cc-capcalera">
            <span class="cc-etiqueta-superior">Nova categoria</span>
            <h1 class="cc-titol">Crear categoria</h1>
            <p class="cc-subtitol">
                Afegeix un nou grup muscular o tipus d'entrenament al catàleg. Els usuaris podran
                filtrar exercicis per aquesta categoria.
            </p>
        </div>

        <div class="cc-graella">

            <div class="cc-targeta">
                <h3>Dades de la categoria</h3>

                {{-- Quan envio aquest form, Laravel fa un POST a admin.categorias.store amb dos camps: 'nom' i 'descripcio'.
                     Aquests valors arriben al CategoriaController@store dins l'objecte Request i es validen amb $request->validate(). --}}
                <form method="POST" action="{{ route('admin.categorias.store') }}">
                    {{-- @csrf genera un token ocult per protegir contra atacs CSRF. Sense aquest, Laravel rebutja el POST amb error 419. --}}
                    @csrf

                    <div class="cc-camp">
                        <label for="nom" class="cc-etiqueta">Nom de la categoria</label>
                        {{-- name="nom" és la clau amb què el controlador rep el valor: $request->nom.
                             value="{{ old('nom') }}" recupera el que l'usuari havia escrit si la validació falla i Laravel torna a aquesta vista,
                             així no perd les dades ja escrites. --}}
                        <input id="nom" type="text" name="nom"
                               value="{{ old('nom') }}"
                               placeholder="Ex: Braços, Cames, Core..."
                               class="cc-entrada @error('nom') no-valid @enderror" required>
                        {{-- @error('nom') comprova si el validador del controlador ha rebutjat aquest camp i mostra el missatge corresponent.
                             $message ve de les regles de validació . --}}
                        @error('nom')
                            <div class="cc-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cc-camp">
                        <label for="descripcio" class="cc-etiqueta">Descripció</label>
                        {{-- En un textarea, el valor va entre les etiquetes (no a value=""). Faig el mateix patró amb old('descripcio'). --}}
                        <textarea id="descripcio" name="descripcio" rows="5"
                                  placeholder="Descriu breument què treballa aquesta categoria..."
                                  class="cc-entrada @error('descripcio') no-valid @enderror"
                                  required style="resize: vertical;">{{ old('descripcio') }}</textarea>
                        @error('descripcio')
                            <div class="cc-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cc-accions">
                        <a href="{{ route('admin.categorias.index') }}" class="cc-boto-contorn">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Tornar
                        </a>
                        <button type="submit" class="cc-boto-primari">
                            <span class="material-symbols-outlined">add_circle</span>
                            Crear categoria
                        </button>
                    </div>
                </form>
            </div>

            <aside>
                <div class="cc-targeta-consell">
                    <h4>Bones pràctiques</h4>
                    <p>Crea categories clares perquè els usuaris trobin ràpidament el que busquen.</p>
                    <ul>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Utilitza noms curts i reconeixibles (1-2 paraules).</span>
                        </li>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Evita duplicats: revisa si ja existeix una categoria similar.</span>
                        </li>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>La descripció ha d'explicar quins músculs implica.</span>
                        </li>
                    </ul>
                    <span class="material-symbols-outlined icona-fons">category</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
