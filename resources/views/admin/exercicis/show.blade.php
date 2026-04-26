{{--
    Detall d'un exercici per a l'admin. Mostro tota la informació de l'exercici
    (nom, descripció, categoria via la relació N:1, imatge si en té) i els
    botons d'editar i eliminar. La imatge es serveix amb Storage::url().
--}}
@extends('layouts.app')

@section('title', $exercici->nom . ' - Admin')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-exercicis-show.css') }}">
@endsection

@section('content')

    <div class="ex-detall">

        <div class="ed-capcalera">
            <div>
                <span class="ed-etiqueta-superior">Detall d'exercici</span>
                <h1 class="ed-titol">{{ $exercici->nom }}</h1>
                <p class="ed-subtitol">
                    {{-- str_pad omple l'ID amb zeros per l'esquerra fins a 3 dígits (1 -> 001, 42 -> 042). Format visual per al codi. --}}
                    Identificador <strong>#EX-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</strong>
                    · Categoria <strong>{{ $exercici->categoria->nom }}</strong>
                </p>
            </div>

            <div class="ed-accions-superiors">
                <a href="{{ route('admin.exercicis.index') }}" class="ed-boto-contorn">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Tornar
                </a>
                <a href="{{ route('admin.exercicis.edit', $exercici) }}" class="ed-boto-primari">
                    <span class="material-symbols-outlined">edit</span>
                    Editar
                </a>
                <form method="POST" action="{{ route('admin.exercicis.destroy', $exercici) }}"
                      onsubmit="return confirm('Segur que vols eliminar aquest exercici?')" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ed-boto-perill">
                        <span class="material-symbols-outlined">delete</span>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <div class="ed-graella">

            <div>
                <div class="ed-contenidor-imatge" style="margin-bottom: 1.5rem;">
                    @if($exercici->imatge)
                        <img src="{{ Storage::url($exercici->imatge) }}" alt="{{ $exercici->nom }}">
                        <span class="ed-distintiu-imatge">Imatge</span>
                    @else
                        <div class="ed-imatge-buida">
                            <span class="material-symbols-outlined">image</span>
                            <span>Sense imatge</span>
                        </div>
                    @endif
                </div>

                <div class="ed-targeta">
                    <h3>Descripció</h3>
                    <p class="ed-descripcio">
                        @if($exercici->descripcio)
                            {{ $exercici->descripcio }}
                        @else
                            Aquest exercici no té descripció.
                        @endif
                    </p>
                </div>
            </div>

            <aside>
                <div class="ed-targeta">
                    <h3>Informació</h3>
                    <ul class="ed-llista-metadades">
                        <li>
                            <span class="ed-clau-metadada">ID</span>
                            <span class="ed-valor-metadada">#EX-{{ str_pad($exercici->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </li>
                        <li>
                            <span class="ed-clau-metadada">Categoria</span>
                            <a href="{{ route('admin.categorias.show', $exercici->categoria) }}" class="ed-xip-categoria">
                                {{ $exercici->categoria->nom }}
                            </a>
                        </li>
                        <li>
                            <span class="ed-clau-metadada">Té imatge</span>
                            <span class="ed-valor-metadada primari">
                                @if($exercici->imatge)
                                    Sí
                                @else
                                    No
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="ed-clau-metadada">Creat</span>
                            <span class="ed-valor-metadada">
                                @if($exercici->created_at)
                                    {{ $exercici->created_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="ed-clau-metadada">Actualitzat</span>
                            <span class="ed-valor-metadada">
                                @if($exercici->updated_at)
                                    {{ $exercici->updated_at->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
