{{--
    Catàleg d'exercicis per al client. Mostro tots els exercicis amb opció
    de filtrar per categoria . La paginació
    manté el filtre amb withQueryString() perquè quan cliques a la pàgina 2 no es perdi el filtre actual
--}}
@extends('layouts.app')

@section('title', 'Exercicis - Muscula')

@section('content')
    <h2 class="mb-4">Exercicis</h2>

    {{-- Filtre per categories. Marco com a actiu el botó de la categoria seleccionada (o "Tots" si no n'hi ha cap). --}}
    <div class="mb-4">
        <a href="{{ route('exercicis.index') }}" class="btn btn-sm @if(!request('categoria')) btn-primary @else btn-outline-primary @endif me-1">
            Tots
        </a>
        @foreach($categories as $categoria)
            <a href="{{ route('exercicis.index', ['categoria' => $categoria->id]) }}"
               class="btn btn-sm @if(request('categoria') == $categoria->id) btn-primary @else btn-outline-primary @endif me-1">
                {{ $categoria->nom }}
            </a>
        @endforeach
    </div>

    {{-- Llista d'exercicis. @forelse és un foreach amb @empty per quan no hi ha resultats. --}}
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($exercicis as $exercici)
            <div class="col">
                <div class="card h-100">
                    @if($exercici->imatge)
                        <img src="{{ Storage::url($exercici->imatge) }}" class="card-img-top" alt="{{ $exercici->nom }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/imagengym.jpg') }}" class="card-img-top" alt="{{ $exercici->nom }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $exercici->nom }}</h5>
                        <span class="badge bg-secondary mb-2">{{ $exercici->categoria->nom }}</span>
                        <p class="card-text">{{ $exercici->descripcio }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No s'han trobat exercicis.</div>
            </div>
        @endforelse
    </div>

    {{-- withQueryString() afegeix els paràmetres actuals (?categoria=ID) als enllaços de paginació, així el filtre es manté entre pàgines. --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $exercicis->withQueryString()->links() }}
    </div>
@endsection
