{{--
    Formulari per crear un exercici nou. Inclou un selector de categoria
    (relació N:1 exercici -> categoria) i opcionalment una imatge. L'admin
    pot pujar fitxers, així que el form fa servir enctype="multipart/form-data"
    i el controlador guarda la imatge amb Storage::put.
--}}
@extends('layouts.app')

@section('title', 'Crear exercici - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-exercicis-create.css') }}">
@endsection

@section('content')

    <div class="ex-crear">

        <div class="ec-capcalera">
            <span class="ec-etiqueta-superior">Nou exercici</span>
            <h1 class="ec-titol">Crear exercici</h1>
            <p class="ec-subtitol">
                Afegeix un nou exercici al catàleg amb la seva categoria, descripció i imatge.
                Els usuaris el podran incloure a les seves rutines.
            </p>
        </div>

        <div class="ec-graella">

            <div class="ec-targeta">
                <h3>Dades de l'exercici</h3>

                {{-- Form que envia 4 camps al ExerciciController@store: nom, categoria_id, descripcio i imatge.
                     enctype="multipart/form-data" és obligatiori per pujar fitxers; sense això el camp file arriba buit al controlador. --}}
                <form method="POST" action="{{ route('admin.exercicis.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="ec-camp">
                        <label for="nom" class="ec-etiqueta">Nom de l'exercici</label>
                        {{-- value="{{ old('nom') }}": si la validació falla i tornem aquí, mantenim el que va escriure l'usuari. --}}
                        <input id="nom" type="text" name="nom"
                               value="{{ old('nom') }}"
                               placeholder="Ex: Press militar amb barra"
                               class="ec-entrada @error('nom') no-valid @enderror" required>
                        @error('nom')
                            <div class="ec-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Selector de categoria (relació N:1). El que envio al controlador és categoria_id (la FK).
                         La variable $categories ve del controlador per omplir el desplegable amb totes les categories disponibles. --}}
                    <div class="ec-camp">
                        <label for="categoria_id" class="ec-etiqueta">Categoria</label>
                        <div class="ec-contenidor-seleccio">
                            <select id="categoria_id" name="categoria_id"
                                    class="ec-entrada @error('categoria_id') no-valid @enderror" required>
                                <option value="">Selecciona una categoria...</option>
                                @foreach($categories as $categoria)
                                    {{-- Si la validació falla, mantinc seleccionada l'opció que l'usuari havia triat. --}}
                                    <option value="{{ $categoria->id }}"
                                            @if(old('categoria_id') == $categoria->id) selected @endif>
                                        {{ $categoria->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('categoria_id')
                            <div class="ec-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ec-camp">
                        <label for="descripcio" class="ec-etiqueta">Descripció</label>
                        <textarea id="descripcio" name="descripcio" rows="5"
                                  placeholder="Descriu l'exercici, tècnica, precaucions..."
                                  class="ec-entrada @error('descripcio') no-valid @enderror"
                                  required style="resize: vertical;">{{ old('descripcio') }}</textarea>
                        @error('descripcio')
                            <div class="ec-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ec-camp">
                        <label for="imatge" class="ec-etiqueta">Imatge (opcional)</label>
                        <div class="ec-fitxer">
                            <div class="ec-imatge-previa">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                            <div class="ec-fitxer-meta">
                                <p>Afegeix una imatge que representi l'exercici</p>
                                <input id="imatge" type="file" name="imatge"
                                       class="ec-fitxer-entrada @error('imatge') no-valid @enderror"
                                       accept="image/*">
                            </div>
                        </div>
                        @error('imatge')
                            <div class="ec-no-valid">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ec-accions">
                        <a href="{{ route('admin.exercicis.index') }}" class="ec-boto-contorn">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Tornar
                        </a>
                        <button type="submit" class="ec-boto-primari">
                            <span class="material-symbols-outlined">add_circle</span>
                            Crear exercici
                        </button>
                    </div>
                </form>
            </div>

            <aside>
                <div class="ec-targeta-consell">
                    <h4>Bones pràctiques</h4>
                    <p>Un exercici ben definit ajuda els usuaris a executar-lo correctament.</p>
                    <ul>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Utilitza un nom descriptiu i reconeixible.</span>
                        </li>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Assigna la categoria més adient per facilitar la cerca.</span>
                        </li>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Afegeix una imatge nítida i ben il·luminada.</span>
                        </li>
                        <li>
                            <span class="material-symbols-outlined">check_circle</span>
                            <span>Explica la tècnica i precaucions a la descripció.</span>
                        </li>
                    </ul>
                    <span class="material-symbols-outlined icona-fons">fitness_center</span>
                </div>
            </aside>
        </div>
    </div>
@endsection
