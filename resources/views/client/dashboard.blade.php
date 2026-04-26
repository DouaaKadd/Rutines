{{--
    Dashboard del client. És la pàgina d'inici després del login.
  
--}}
@extends('layouts.app')

@section('title', 'Inici - Muscula')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/client-dashboard.css') }}">
@endsection

@section('content')
    @php
        $imatgesCategoria = [
            'Braços' => 'brazos.jpg',
            'Cames' => 'pierna.jpg',
            'Pit' => 'pecho.jpg',
            'Esquena' => 'espalda.jpg',
            'Core' => 'core.jpg',
        ];
        // Imatges rotatives per les rutines: faig servir l'ID de la rutina amb mòdul per repartir-les sense haver de guardar-les a la BD.
        $imatgesRotatives = ['ImagenGym1.jpg', 'ImagenGym2.jpg', 'ImagenGym3.jpg', 'ImagenGym4.jpg', 'ImagenGym5.jpg'];
    @endphp


    <div class="tauler-client">

        <section class="tc-portada">
            <div class="tc-portada-intro">
                <span class="etiqueta-superior">Panell de control</span>
                <h1>Hola,<br>{{ Auth::user()->name }}!</h1>
                <p class="text-principal">Benvingut/da de nou. Avui és un bon dia per superar els teus límits.</p>
            </div>

            <div class="tc-targeta-perfil">
                <div class="tc-contenidor-avatar">
                    <div class="tc-avatar">
                        <img src="{{ asset('images/imgperfilusuario.jpg') }}" alt="{{ Auth::user()->name }}">
                    </div>
                    <div class="tc-distintiu-avatar">
                        <span class="material-symbols-outlined">verified</span>
                    </div>
                </div>

                {{-- Accedeixo a les dades del perfil via la relació 1:1 Auth::user()->client. Email viu a users; DNI/telèfon/data_naixement viuen a clients. --}}
                <div class="tc-informacio-perfil">
                    <div class="tc-element-info">
                        <span class="etiqueta">Email</span>
                        <p class="valor">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="tc-element-info">
                        <span class="etiqueta">DNI</span>
                        <p class="valor">{{ Auth::user()->client->dni }}</p>
                    </div>
                    <div class="tc-element-info">
                        <span class="etiqueta">Telèfon</span>
                        <p class="valor">{{ Auth::user()->client->telefon }}</p>
                    </div>
                    <div class="tc-element-info">
                        <span class="etiqueta">Data naixement</span>
                        <p class="valor">{{ Auth::user()->client->data_naixement }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="tc-capcalera-seccio">
                <div>
                    <h2>Categories</h2>
                    <p>Explora els exercicis dividits per grups musculars i optimitza el teu entrenament.</p>
                </div>
                <a href="{{ route('exercicis.index') }}" class="tc-enllac-accio">
                    Veure tots <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            {{-- Recorro totes les categories. Cada targeta enllaça a la vista d'exercicis filtrada per aquella categoria. --}}
            <div class="tc-graella-categories">
                @foreach($categories as $categoria)
                    @php
                        // Si la categoria té imatge , la faig servir; si no, una de genèrica.
                        if (isset($imatgesCategoria[$categoria->nom])) {
                            $imatgeCategoria = $imatgesCategoria[$categoria->nom];
                        } else {
                            $imatgeCategoria = 'imagengym.jpg';
                        }
                    @endphp
                    <a href="{{ route('exercicis.index', ['categoria' => $categoria->id]) }}" class="tc-categoria">
                        <div class="tc-imatge-categoria">
                            <img src="{{ asset('images/' . $imatgeCategoria) }}"
                                 alt="{{ $categoria->nom }}">
                        </div>
                        <h3 class="tc-titol-categoria">{{ $categoria->nom }}</h3>
                        <p class="tc-descripcio-categoria">{{ $categoria->descripcio }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        <section>
            <div class="tc-contenidor-rutines">
                <div class="tc-graella-rutines">
                    <div class="tc-capcalera-rutines">
                        <h2>Les meves rutines</h2>
                        <p>Gestiona els teus plans d'entrenament personalitzats i mantingues el ritme.</p>

                        {{-- Si el client té rutines mostro un resum de les 3 primeres. --}}
                        @if($rutines->count() > 0)
                            <div class="tc-llista-rutines">
                                @foreach($rutines->take(3) as $rutina)
                                    <a href="{{ route('rutines.show', $rutina) }}" class="tc-targeta-rutina">
                                        <div class="tc-miniatura-rutina">
                                            <img src="{{ asset('images/' . $imatgesRotatives[$rutina->id % count($imatgesRotatives)]) }}" alt="{{ $rutina->nom }}">
                                        </div>
                                        <div class="tc-cos-rutina">
                                            <div class="tc-cap-rutina">
                                                <h4 class="tc-titol-rutina">{{ $rutina->nom }}</h4>
                                                <span class="tc-distintiu-activa">Activa</span>
                                            </div>
                                            <p class="tc-descripcio-rutina">
                                                @if($rutina->resum)
                                                    {{ $rutina->resum }}
                                                @else
                                                    Sense resum
                                                @endif
                                            </p>
                                            <div class="tc-metadades-rutina">
                                                <span>
                                                    <span class="material-symbols-outlined">schedule</span>
                                                    {{ $rutina->duracio }} min
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="tc-buit">
                                <span class="material-symbols-outlined">info</span>
                                <div>
                                    <h4>Sense rutines actives</h4>
                                    <p>Encara no tens cap rutina. Crea la teva primera rutina per començar a fer el seguiment del teu progrés!</p>
                                </div>
                            </div>
                        @endif

                        <div class="tc-accions-rutines">
                            <a href="{{ route('rutines.create') }}" class="tc-boto-primari">
                                <span class="material-symbols-outlined">add</span>
                                Nova rutina
                            </a>
                            <a href="{{ route('rutines.index') }}" class="tc-boto-secundari">
                                Veure totes
                            </a>
                        </div>
                    </div>

                    <div class="tc-visual-rutines">
                        <div class="tc-imatge-rutines">
                            <img src="{{ asset('images/ImagenGym4.jpg') }}" alt="Muscula gym">
                            <div class="tc-cita">
                                <p>"La disciplina és el pont entre les metes i els èxits."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
