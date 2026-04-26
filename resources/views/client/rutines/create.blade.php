{{--
    Formulari per crear una rutina nova.
--}}
@extends('layouts.app')

@section('title', 'Crear rutina - Muscula')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/client-rutines-create.css') }}">
@endsection

@section('content')

    <div class="crear-rutina-contenidor">
        <div class="crear-rutina-targeta">
            <div class="panell-lateral">
                <div class="panell-lateral-fons">
                    <img src="{{ asset('images/ImagenGym3.jpg') }}" alt="Muscula background">
                </div>
                <div class="panell-lateral-contingut">
                    <div>
                        <h1 class="panell-lateral-titol">Potencia el teu entrenament</h1>
                        <p class="panell-lateral-subtitol">
                            Crea una rutina personalitzada per fer el seguiment del teu progrés i assolir
                            els teus objectius fitness amb Muscula.
                        </p>
                    </div>
                    <div class="panell-lateral-element">
                        <div class="caixa-icona">
                            <span class="material-symbols-outlined">timer</span>
                        </div>
                        <span class="label">Control total</span>
                    </div>
                </div>
            </div>

            <div class="panell-formulari">
                <h2>Crear nova rutina</h2>
                <p class="subtitol">Defineix els detalls bàsics de la teva nova sessió d'entrenament.</p>

                {{-- Aquest form envia al RutinaController@store amb 3 camps: nom, duracio i resum.
                     El client_id NO el passo aquí: el controlador l'agafa de Auth::user()->client->id per seguretat--}}
                <form method="POST" action="{{ route('rutines.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="nom" class="etiqueta-camp">Nom de la rutina</label>
                        {{-- name="nom" -> $request->nom al controlador.
                             old('nom'): si la validació falla, mostra el valor que l'usuari havia escrit. --}}
                        <input id="nom" type="text" name="nom" value="{{ old('nom') }}"
                               placeholder="Ex: Hipertròfia de Cames"
                               class="camp-entrada @error('nom') no-valid @enderror" required>
                        {{-- @error mostra el missatge si el validador del controlador ha rebutjat aquest camp. --}}
                        @error('nom')
                            <div class="missatge-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="duracio" class="etiqueta-camp">Duració (minuts)</label>
                        <div class="camp-amb-icona">
                            
                            <input id="duracio" type="number" name="duracio" value="{{ old('duracio') }}"
                                   min="1" placeholder="60"
                                   class="camp-entrada @error('duracio') no-valid @enderror" required>
                            <span class="icona-camp material-symbols-outlined">schedule</span>
                        </div>
                        @error('duracio')
                            <div class="missatge-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="resum" class="etiqueta-camp">Resum</label>
                        <textarea id="resum" name="resum" rows="4"
                                  placeholder="Descriu breument l'objectiu d'aquesta rutina..."
                                  class="camp-entrada @error('resum') no-valid @enderror"
                                  style="resize: none;">{{ old('resum') }}</textarea>
                        @error('resum')
                            <div class="missatge-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="accions-formulari">
                        <a href="{{ route('rutines.index') }}" class="boto-tornar">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Tornar
                        </a>
                        <button type="submit" class="boto-enviar">
                            Crear rutina
                            <span class="material-symbols-outlined">add_circle</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
