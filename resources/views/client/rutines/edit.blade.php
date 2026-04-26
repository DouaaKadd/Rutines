{{--
    Formulari d'edició d'una rutina existent. Reaprofito el mateix patró
    que al create però afegint @method('PUT')--}}
@extends('layouts.app')

@section('title', 'Editar rutina - Muscula')

@section('content')
    <h2 class="mb-4">Editar rutina: {{ $rutina->nom }}</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('rutines.update', $rutina) }}">
                @csrf
                {{-- @method('PUT') simula PUT amb un camp ocult perquè els navegadors només envien GET/POST. --}}
                @method('PUT')

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la rutina</label>
                    {{-- old('nom', $rutina->nom): primer cop carrega el valor actual de la BD; si la validació falla, manté el que va escriure l'usuari. --}}
                    <input id="nom" type="text" name="nom" value="{{ old('nom', $rutina->nom) }}" class="form-control @error('nom') is-invalid @enderror" required>
                    {{-- @error mostra l'error de validació d'aquest camp si n'hi ha. --}}
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="resum" class="form-label">Resum</label>
                    <textarea id="resum" name="resum" rows="3" class="form-control @error('resum') is-invalid @enderror">{{ old('resum', $rutina->resum) }}</textarea>
                    @error('resum')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="duracio" class="form-label">Duracio (minuts)</label>
                    <input id="duracio" type="number" name="duracio" value="{{ old('duracio', $rutina->duracio) }}" min="1" class="form-control @error('duracio') is-invalid @enderror" required>
                    @error('duracio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('rutines.show', $rutina) }}" class="btn btn-secondary">Tornar</a>
                    <button type="submit" class="btn btn-primary">Guardar canvis</button>
                </div>
            </form>
        </div>
    </div>
@endsection
