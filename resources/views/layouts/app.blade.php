{{--
    Layout principal de l'aplicació. Totes les vistes l'estenen per
    heretar el navbar i els estils. Faig servir Bootswatch (tema Pulse)
    per tenir Bootstrap amb un disseny ja fet i no haver de fer CSS des de zero.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Muscula')</title>
    {{-- Bootswatch Pulse per l'estètica i Bootstrap Icons + Material Symbols per les icones de la navbar i dels botons. --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/pulse/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined { vertical-align: middle; font-size: 1.25rem; }
    </style>
    {{-- Cada vista pot injectar el seu fitxer CSS aquí amb @section('styles'). Així no carrego CSS innecessari a totes les vistes. --}}
    @yield('styles')
</head>
<body>
    {{-- El navbar el tinc en un partial separat perquè és llarg i el reaprofito a totes les vistes. --}}
    @include('layouts.navbar')

    <main class="container py-4">
        {{-- Suporto les dues maneres de passar contingut: $slot (components Breeze) i @yield('content') (les meves vistes). --}}
        @isset($slot)
            {{ $slot }}
        @endisset
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
