{{--
    Vista de login. He customitzat l'aspecte que portava per defecte Breeze
    perquè quadri amb el disseny de Muscula. El form envia a la ruta 'login'
    de Breeze, que és qui fa la verificació de credencials i la redirecció:
    si l'usuari és admin l'envia a /admin/dashboard, si no a /dashboard
--}}
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Muscula - Iniciar sessio</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    {{-- CSS específic d'aquesta vista, separat per mantenir el Blade net. --}}
    <link rel="stylesheet" href="{{ asset('css/auth-login.css') }}">
</head>
<body>
    <main>
        <div class="bombolla bombolla-1"></div>
        <div class="bombolla bombolla-2"></div>

        <div class="contenidor-acces">
            <div class="targeta-acces">
                <div class="capcalera-targeta">
                    <h1>Iniciar sessio</h1>
                    <p>Benvingut de nou a Muscula Performance.</p>
                </div>

                {{-- Form que envia 3 camps a la ruta login de Breeze: email, password i (opcionalment) remember.
                     Breeze comprova si l'email + password coincideixen amb un usuari de la BD i, si és així, fa login.
                     @csrf és OBLIGATORI: Laravel valida aquest token al rebre el POST i si no hi és rebutja la petició. --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    {{-- Email --}}
                    <div class="grup-camp">
                        <label class="etiqueta-camp" for="email">Email</label>
                        <div class="contenidor-entrada">
                            <span class="icona-entrada material-symbols-outlined">mail</span>
                            {{-- old('email'): si el login falla (credencials incorrectes), repintem l'email perquè l'usuari no l'hagi de tornar a escriure.
                                 NO faig el mateix amb la contrasenya per seguretat. --}}
                            <input class="camp-entrada @error('email') no-valid @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="correu@exemple.com" required autofocus type="email"/>
                        </div>
                        {{-- @error('email') mostra el missatge si Breeze ha rebutjat el login (per exemple: 'Aquestes credencials no coincideixen'). --}}
                        @error('email')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contrasenya --}}
                    <div class="grup-camp">
                        <label class="etiqueta-camp" for="password">Contrasenya</label>
                        <div class="contenidor-entrada">
                            <span class="icona-entrada material-symbols-outlined">lock</span>
                            <input class="camp-entrada @error('password') no-valid @enderror"
                                   id="password" name="password"
                                   placeholder="••••••••" required type="password"/>
                        </div>
                        @error('password')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Recorda'm --}}
                    <div class="opcions-formulari">
                        <div class="contenidor-casella">
                            <input id="remember-me" name="remember" type="checkbox"/>
                            <label for="remember-me">Recorda'm</label>
                        </div>
                    </div>

                    {{-- Boto --}}
                    <button class="boto-enviar" type="submit">
                        <span>Iniciar sessio</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>

                <div class="separador">
                    <span class="text-separador">O</span>
                </div>

                <div class="peu-targeta">
                    <p>
                        No tens compte?
                        <a href="{{ route('register') }}">Registra't</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <div class="fons-visual">
        <img alt="Interior de gimnas" src="{{ asset('images/ImagenGym1.jpg') }}"/>
        <div class="capa-fons"></div>
    </div>

</body>
</html>
