{{--
    Detall d'una categoria. Mostro la descripció i la llista d'exercicis
    associats. La consulta $categoria->exercicis()->get() utilitza la
    relació hasMany declarada al model Categoria (1:N categoria -> exercicis).
--}}
@extends('layouts.app')

@section('title', $categoria->nom . ' - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-categorias-show.css') }}">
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
        if (isset($iconsCategoria[$categoria->nom])) {
            $icona = $iconsCategoria[$categoria->nom];
        } else {
            $icona = 'fitness_center';
        }
        // Recupero els exercicis d'aquesta categoria via la relació 1:N declarada al model.
        $exercicis = $categoria->exercicis()->get();
    @endphp


    <div class="cat-detall">

        <div class="cd-capcalera">
            <div>
                <span class="cd-etiqueta-superior">Detall de categoria</span>
                <div class="cd-fila-titol">
                    <span class="cd-icona-portada">
                        <span class="material-symbols-outlined">{{ $icona }}</span>
                    </span>
                    <h1 class="cd-titol">{{ $categoria->nom }}</h1>
                </div>
                <p class="cd-subtitol">
                    {{-- str_pad omple l'ID amb zeros per l'esquerra fins a 3 dígits (1 -> 001). --}}
                    Identificador <strong>#CAT-{{ str_pad($categoria->id, 3, '0', STR_PAD_LEFT) }}</strong>
                    · {{ $exercicis->count() }} @if($exercicis->count() === 1) exercici associat @else exercicis associats @endif
                </p>
            </div>

            <div class="cd-accions-superiors">
                <a href="{{ route('admin.categorias.index') }}" class="cd-boto-contorn">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Tornar
                </a>
                <a href="{{ route('admin.categorias.edit', $categoria) }}" class="cd-boto-primari">
                    <span class="material-symbols-outlined">edit</span>
                    Editar
                </a>
                <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}"
                      onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="cd-boto-perill">
                        <span class="material-symbols-outlined">delete</span>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <div class="cd-graella">
            <div class="cd-targeta">
                <h3>Descripció</h3>
                <p class="cd-descripcio">
                    @if($categoria->descripcio)
                        {{ $categoria->descripcio }}
                    @else
                        Aquesta categoria no té descripció.
                    @endif
                </p>
            </div>

            <div class="cd-targeta">
                <h3>Informació</h3>
                <ul class="cd-llista-metadades">
                    <li>
                        <span class="cd-clau-metadada">ID</span>
                        <span class="cd-valor-metadada">#CAT-{{ str_pad($categoria->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </li>
                    <li>
                        <span class="cd-clau-metadada">Exercicis</span>
                        <span class="cd-valor-metadada primari">{{ $exercicis->count() }}</span>
                    </li>
                    <li>
                        <span class="cd-clau-metadada">Creada</span>
                        <span class="cd-valor-metadada">
                            @if($categoria->created_at)
                                {{ $categoria->created_at->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </span>
                    </li>
                    <li>
                        <span class="cd-clau-metadada">Actualitzada</span>
                        <span class="cd-valor-metadada">
                            @if($categoria->updated_at)
                                {{ $categoria->updated_at->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- ====== EXERCICIS ASSOCIATS ====== --}}
        <div class="cd-capcalera-seccio">
            <h3>Exercicis d'aquesta categoria</h3>
            <span class="cd-xip-comptador">{{ $exercicis->count() }} @if($exercicis->count() === 1) exercici @else exercicis @endif</span>
        </div>

        @if($exercicis->count() > 0)
            <section class="cd-targeta-exercicis">
                <div class="cd-contenidor-taula">
                    <table class="cd-taula">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Exercici</th>
                                <th class="cd-text-dreta">Accions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($exercicis as $exercici)
                                <tr>
                                    <td class="cd-ex-id">#EX-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="cd-ex-nom">
                                            <div class="cd-miniatura">
                                                @if($exercici->imatge)
                                                    <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                                                @else
                                                    <span class="material-symbols-outlined">image</span>
                                                @endif
                                            </div>
                                            <span class="etiqueta">{{ $exercici->nom }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="cd-cella-accions">
                                            <a href="{{ route('admin.exercicis.show', $exercici) }}"
                                               class="cd-boto-icona" title="Veure">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </a>
                                            <a href="{{ route('admin.exercicis.edit', $exercici) }}"
                                               class="cd-boto-icona" title="Editar">
                                                <span class="material-symbols-outlined">edit</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <div class="cd-buit">
                <span class="material-symbols-outlined">inbox</span>
                <p>Encara no hi ha exercicis en aquesta categoria.</p>
            </div>
        @endif
    </div>
@endsection
