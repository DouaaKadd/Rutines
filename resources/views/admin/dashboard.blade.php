{{--
    Dashboard de l'administrador. Mostro un resum amb el total d'exercicis
    i categories i dues taules per gestionar-los amb les accions de
    veure/editar/eliminar. L'accés a aquesta vista està protegit pel
    middleware 'admin' (només l'usuari admin@admin.cat hi pot entrar).
--}}
@extends('layouts.app')

@section('title', 'Panell d\'administració - Muscula')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endsection

@section('content')

    <div class="tauler-admin">

        <div class="ta-capcalera">
            <div>
                <span class="ta-etiqueta-superior">Panell de gestió</span>
                <h1 class="ta-titol">Catàleg del gimnàs</h1>
            </div>

            <div class="ta-estadistiques">
                <div class="ta-targeta-estadistica">
                    <span class="ta-etiqueta-estadistica">Total exercicis</span>
                    <span class="ta-valor-estadistica primari">{{ $exercicis->count() }}</span>
                </div>
                <div class="ta-targeta-estadistica">
                    <span class="ta-etiqueta-estadistica">Categories actives</span>
                    <span class="ta-valor-estadistica terciari">{{ $categories->count() }}</span>
                </div>
            </div>
        </div>

        <div class="ta-graella">

            <section>
                <div class="ta-seccio">
                    <div class="ta-capcalera-seccio">
                        <h2>Categories</h2>
                        <a href="{{ route('admin.categorias.create') }}" class="ta-enllac-boto">
                            <span class="material-symbols-outlined">add_circle</span>
                            Nova categoria
                        </a>
                    </div>

                    <div class="ta-contenidor-taula">
                        <table class="ta-taula">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Descripció</th>
                                    <th class="ta-text-dreta">Accions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $categoria)
                                    <tr>
                                        {{-- str_pad amb 2 dígits aquí (1 -> 01, 12 -> 12). Per als exercicis més avall faig servir 3 perquè n'hi ha més. Format visual. --}}
                                        <td class="ta-id">{{ str_pad($categoria->id, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="ta-cella-nom">{{ $categoria->nom }}</td>
                                        <td class="ta-cella-descripcio">{{ Str::limit($categoria->descripcio, 60) }}</td>
                                        <td>
                                            <div class="ta-accions">
                                                <a href="{{ route('admin.categorias.show', $categoria) }}"
                                                   class="ta-boto-icona veure" title="Veure">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </a>
                                                <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                                   class="ta-boto-icona editar" title="Editar">
                                                    <span class="material-symbols-outlined">edit</span>
                                                </a>
                                                <form method="POST"
                                                      action="{{ route('admin.categorias.destroy', $categoria) }}"
                                                      onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ta-boto-icona eliminar" title="Eliminar">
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
                </div>
            </section>

            {{-- ====== EXERCICIS ====== --}}
            <section>
                <div class="ta-seccio">
                    <div class="ta-capcalera-seccio degradat">
                        <div>
                            <h2>Biblioteca d'exercicis</h2>
                            <p class="subtitol">Catàleg complet d'activitats per grup muscular</p>
                        </div>
                        <a href="{{ route('admin.exercicis.create') }}" class="ta-boto-blanc">
                            <span class="material-symbols-outlined">add</span>
                            Nou exercici
                        </a>
                    </div>

                    <div class="ta-contenidor-taula">
                        <table class="ta-taula">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Categoria</th>
                                    <th>Imatge</th>
                                    <th class="ta-text-dreta">Accions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- $exercici->categoria ve de la relació belongsTo (N:1 exercici -> categoria) declarada al model. --}}
                                @foreach($exercicis as $exercici)
                                    <tr>
                                        <td class="ta-id">E-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</td>
                                        <td class="ta-cella-nom">{{ $exercici->nom }}</td>
                                        <td>
                                            <span class="ta-xip-categoria">{{ $exercici->categoria->nom }}</span>
                                        </td>
                                        <td>
                                            <div class="ta-miniatura">
                                                @if($exercici->imatge)
                                                    <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                                                @else
                                                    <img src="{{ asset('images/imagengym.jpg') }}" alt="{{ $exercici->nom }}">
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ta-accions">
                                                <a href="{{ route('admin.exercicis.show', $exercici) }}"
                                                   class="ta-boto-icona veure" title="Veure">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </a>
                                                <a href="{{ route('admin.exercicis.edit', $exercici) }}"
                                                   class="ta-boto-icona editar" title="Editar">
                                                    <span class="material-symbols-outlined">edit</span>
                                                </a>
                                                <form method="POST"
                                                      action="{{ route('admin.exercicis.destroy', $exercici) }}"
                                                      onsubmit="return confirm('Segur que vols eliminar aquest exercici?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ta-boto-icona eliminar" title="Eliminar">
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
                </div>
            </section>
        </div>
    </div>
@endsection
