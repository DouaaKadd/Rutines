{{--
    Llistat d'exercicis de l'admin. Mostro estadístiques sobre el catàleg
    (totals, exercicis amb imatge, categoria més popular) i una taula amb
    les accions CRUD. 
--}}
@extends('layouts.app')

@section('title', 'Exercicis - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-exercicis-index.css') }}">
@endsection

@section('content')
    @php
        // Mètriques per al panell d'estadístiques de dalt.

        // Inicialitzo les variables que aniré omplint dins del foreach.
        $ambImatge = 0;              // contador d'exercicis que tenen imatge
        $categoriesIds = [];         // array on guardo els IDs de categoria que ja he vist
        $compteCategories = [];      // array que mapeja nom de categoria -> quants exercicis té

        // Recorro tots els exercicis una sola vegada i actualitzo les tres mètriques alhora.
        foreach ($exercicis as $exercici) {
            // 1) Si té imatge, sumo 1 al contador.
            if (!empty($exercici->imatge)) {
                $ambImatge++;
            }
            // 2) Si encara no he vist aquest categoria_id, l'afegeixo a la llista.
            //    in_array() em diu si un valor ja existeix dins l'array.
            if (!in_array($exercici->categoria_id, $categoriesIds)) {
                $categoriesIds[] = $exercici->categoria_id;
            }
            // 3) Compto quants exercicis té cada categoria.
            //    Si la clau (nom de categoria) ja existeix a l'array, l'incremento.
            //    Si no, la creo amb valor 1.
            $nomCat = $exercici->categoria->nom;
            if (isset($compteCategories[$nomCat])) {
                $compteCategories[$nomCat]++;
            } else {
                $compteCategories[$nomCat] = 1;
            }
        }
        // El nombre de categories diferents és simplement la mida de l'array d'IDs únics.
        $categoriesDiferents = count($categoriesIds);

        // Per trobar la categoria "top" recorro l'array de comptadors i em quedo amb la que té el valor més alt.
        $categoriaMesPopular = null;
        $maxCompte = 0;
        foreach ($compteCategories as $nom => $compte) {
            if ($compte > $maxCompte) {
                $maxCompte = $compte;
                $categoriaMesPopular = $nom;
            }
        }
    @endphp


    <div class="ex-llistat">

        <div class="ex-capcalera">
            <div>
                <span class="ex-etiqueta-superior">Administració</span>
                <h1 class="ex-titol">Biblioteca d'exercicis</h1>
                <p class="ex-subtitol">
                    Gestiona el catàleg complet d'exercicis disponibles per als usuaris.
                    Afegeix-ne de nous, edita'ls o elimina els que ja no s'utilitzin.
                </p>
            </div>
            <a href="{{ route('admin.exercicis.create') }}" class="ex-boto-primari">
                <span class="material-symbols-outlined">add</span>
                Nou exercici
            </a>
        </div>

        <div class="ex-estadistiques">
            <div class="ex-estadistica accent">
                <span class="ex-etiqueta-estadistica">Total exercicis</span>
                <p class="ex-valor-estadistica">{{ $exercicis->count() }}</p>
            </div>
            <div class="ex-estadistica">
                <span class="ex-etiqueta-estadistica">Amb imatge</span>
                <p class="ex-valor-estadistica terciari">{{ $ambImatge }}</p>
            </div>
            <div class="ex-estadistica">
                <span class="ex-etiqueta-estadistica">Categoria top</span>
                <p class="ex-valor-estadistica primari">
                    @if($categoriaMesPopular)
                        {{ $categoriaMesPopular }}
                    @else
                        —
                    @endif
                </p>
            </div>
            <div class="ex-consell">
                <div>
                    <p class="consell-etiqueta">Consell de gestió</p>
                    <p class="consell-text">Afegeix imatges de qualitat per ajudar els usuaris a identificar ràpidament cada exercici.</p>
                </div>
                <span class="material-symbols-outlined consell-icona">lightbulb</span>
            </div>
        </div>

        <section class="ex-targeta-taula">
            <div class="ex-capcalera-taula">
                <span class="ex-xip-comptador">{{ $exercicis->count() }} exercicis en {{ $categoriesDiferents }} 
                    @if($categoriesDiferents === 1) categoria 
                    @else categories 
                    @endif
                </span>
            </div>

            <div class="ex-contenidor-taula">
                <table class="ex-taula">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Exercici</th>
                            <th>Categoria</th>
                            <th class="ex-text-dreta">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exercicis as $exercici)
                            <tr>
                                {{-- str_pad omple l'ID amb zeros per l'esquerra fins a 3 dígits (1 -> 001, 12 -> 012). Format visual. --}}
                                <td class="ex-id-ref">#EX-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="ex-cella-nom">
                                        @if($exercici->imatge)
                                            <div class="ex-miniatura">
                                                <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                                            </div>
                                        @else
                                            <div class="ex-miniatura empty">
                                                <span class="material-symbols-outlined">image</span>
                                            </div>
                                        @endif
                                        <span class="ex-nom">{{ $exercici->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="ex-xip-categoria">{{ $exercici->categoria->nom }}</span>
                                </td>
                                <td>
                                    <div class="ex-accions">
                                        <a href="{{ route('admin.exercicis.show', $exercici) }}"
                                           class="ex-boto-icona veure" title="Veure">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.exercicis.edit', $exercici) }}"
                                           class="ex-boto-icona editar" title="Editar">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.exercicis.destroy', $exercici) }}"
                                              onsubmit="return confirm('Segur que vols eliminar aquest exercici?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ex-boto-icona eliminar" title="Eliminar">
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

        <div class="ex-banner">
            <img src="{{ asset('images/imagengym.jpg') }}" alt="Gym">
            <div class="ex-banner-capa">
                <div class="ex-banner-contingut">
                    <h4>Enriqueix el catàleg</h4>
                    <p>Afegeix nous exercicis amb imatges i descripcions detallades perquè els teus usuaris puguin crear rutines variades.</p>
                    <a href="{{ route('admin.exercicis.create') }}" class="ex-banner-boto">Nou exercici</a>
                </div>
            </div>
        </div>

    </div>
@endsection
