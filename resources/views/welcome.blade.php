{{--
    Pàgina de benvinguda. És la landing pública (ruta /) que mostro a qui no
    està loguejat. Té només una breu descripció i dos botons: anar al login
    o anar al registre.
--}}
@extends('layouts.guest')

@section('title', 'Benvingut - Muscula')

@section('content')
    <div class="text-center py-5">
        <h1 class="fw-bold text-primary mb-3">Benvingut a Muscula</h1>
        <p class="text-muted mb-4 mx-auto" style="max-width: 32rem;">
            La teva aplicació per gestionar rutines de gimnàs. Crea les teves pròpies rutines,
            explora exercicis per categories i aconsegueix els teus objectius!
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar sessió</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Registrar-se</a>
        </div>
    </div>
@endsection
