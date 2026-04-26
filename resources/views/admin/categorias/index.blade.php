{{--
    Vista d'admin per gestionar categories. Mostro estadístiques (total i la més
    utilitzada) i una taula amb les accions CRUD. La variable $categories ve
    del controlador amb withCount('exercicis') per evitar fer una consulta
    addicional per cada categoria a l'hora de comptar quants exercicis té.
--}}
@extends('layouts.app')

@section('title', 'Categories - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-categorias-index.css') }}">
@endsection

@section('content')
    @php
        $iconsCategoria = [
            'Braços' => 'fitness_center',
            'Cames' => 'directions_run',
            'Pit' => 'accessibility_new',
            'Esquena' => 'self_improvement',
            'Core' => 'sports_gymnastics',
        ];

        // Calculo aquí mateix la categoria amb més exercicis ordenant la col·lecció pel comptador exercicis_count.
        $mesUtilitzada = $categories->sortByDesc('exercicis_count')->first();
    @endphp


    <div class="cat-llistat">

        <div class="cl-capcalera">
            <div>
                <span class="cl-etiqueta-superior">Administració</span>
                <h1 class="cl-titol">Biblioteca de categories</h1>
                <p class="cl-subtitol">
                    Organitza els teus exercicis definint grups musculars i tipologies d'entrenament
                    personalitzades per als teus usuaris.
                </p>
            </div>
            <a href="{{ route('admin.categorias.create') }}" class="cl-boto-primari">
                <span class="material-symbols-outlined">add</span>
                Nova categoria
            </a>
        </div>

        <div class="cl-estadistiques">
            <div class="cl-estadistica accent">
                <span class="cl-etiqueta-estadistica">Total categories</span>
                <p class="cl-valor-estadistica">{{ $categories->count() }}</p>
            </div>
            <div class="cl-estadistica">
                <span class="cl-etiqueta-estadistica">Més utilitzada</span>
                <p class="cl-valor-estadistica primari">
                    @if($mesUtilitzada)
                        {{ $mesUtilitzada->nom }}
                    @else
                        —
                    @endif
                </p>
            </div>
            <div class="cl-consell">
                <div>
                    <p class="consell-etiqueta">Consell de gestió</p>
                    <p class="consell-text">Mantingues les categories simples per facilitar la cerca d'exercicis als usuaris.</p>
                </div>
                <span class="material-symbols-outlined consell-icona">lightbulb</span>
            </div>
        </div>

        <section class="cl-targeta-taula">
            <div class="cl-capcalera-taula">
                <span class="cl-xip-comptador">{{ $categories->count() }} categories</span>
            </div>

            <div class="cl-contenidor-taula">
                <table class="cl-taula">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom de la categoria</th>
                            <th>Descripció</th>
                            <th>Exercicis</th>
                            <th class="cl-text-dreta">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $i => $categoria)
                            <tr>
                                {{-- str_pad omple l'ID amb zeros per l'esquerra fins a 3 dígits (1 -> 001, 12 -> 012).  --}}
                                <td class="cl-id">#CAT-{{ str_pad($categoria->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="cl-cella-nom">
                                        <span class="cl-caixa-icona @if($i % 2 === 1) alt @endif">
                                            <span class="material-symbols-outlined">
                                                @if(isset($iconsCategoria[$categoria->nom]))
                                                    {{ $iconsCategoria[$categoria->nom] }}
                                                @else
                                                    fitness_center
                                                @endif
                                            </span>
                                        </span>
                                        <span class="cl-nom">{{ $categoria->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <p class="cl-descripcio">{{ Str::limit($categoria->descripcio, 70) }}</p> 
                                </td>
                                {{-- exercicis_count el genera withCount('exercicis') al controlador, així no faig N+1 consultes. --}}
                                <td>
                                    <span class="cl-pastilla-comptador">{{ $categoria->exercicis_count }} items</span>
                                </td>
                                <td>
                                    <div class="cl-accions">
                                        <a href="{{ route('admin.categorias.show', $categoria) }}"
                                           class="cl-boto-icona veure" title="Veure">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                           class="cl-boto-icona editar" title="Editar">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.categorias.destroy', $categoria) }}"
                                              onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cl-boto-icona eliminar" title="Eliminar">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="cl-banner">
            <img src="{{ asset('images/ImagenGym5.jpg') }}" alt="Gym">
            <div class="cl-banner-capa">
                <div class="cl-banner-contingut">
                    <h4>Organitza el teu catàleg</h4>
                    <p>Agrupa els exercicis en categories clares perquè els teus usuaris trobin ràpidament el que busquen.</p>
                    <a href="{{ route('admin.categorias.create') }}" class="cl-banner-boto">Nova categoria</a>
                </div>
            </div>
        </div>

    </div>
@endsection
