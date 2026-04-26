{{--
    Llistat de rutines del client. Mostro només les rutines del client loguejat
   
--}}
@extends('layouts.app')

@section('title', 'Les meves rutines - Muscula')

@section('content')
    @php
        // Reaprofito el mateix array d'imatges que al dashboard per mantenir coherència visual.
        $imatgesRotatives = ['ImagenGym1.jpg', 'ImagenGym2.jpg', 'ImagenGym3.jpg', 'ImagenGym4.jpg', 'ImagenGym5.jpg'];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Les meves rutines</h2>
        <a href="{{ route('rutines.create') }}" class="btn btn-primary">+ Nova rutina</a>
    </div>

    @if($rutines->count() > 0)
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($rutines as $rutina)
                <div class="col">
                    <div class="card h-100">
                        <img src="{{ asset('images/' . $imatgesRotatives[$rutina->id % count($imatgesRotatives)]) }}" class="card-img-top" alt="{{ $rutina->nom }}" style="height: 180px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $rutina->nom }}</h5>
                            <p class="card-text">{{ Str::limit($rutina->resum, 100) }}</p>
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('rutines.show', $rutina) }}" class="btn btn-sm btn-primary">Veure</a>
                                <a href="{{ route('rutines.edit', $rutina) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                {{-- Eliminar és un POST amb @method('DELETE') perquè els navegadors no envien DELETE directament. --}}
                                <form method="POST" action="{{ route('rutines.destroy', $rutina) }}" onsubmit="return confirm('Segur que vols eliminar aquesta rutina?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            Encara no tens cap rutina. Crea la teva primera rutina!
        </div>
    @endif
@endsection
