{{--
    Vista de registre. Aquí l'usuari crea alhora el seu compte (taula users
    de Breeze) i el seu perfil de client (taula clients amb dni, telefon,
    data_naixement). El RegisteredUserController fa servir la relació 1:1
    user-client per crear les dues files de cop.
--}}
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Muscula - Registre</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    {{-- CSS específic d'aquesta vista, separat per mantenir el Blade net. --}}
    <link rel="stylesheet" href="{{ asset('css/auth-register.css') }}">
</head>
<body>
    <div class="accent-fons-1"></div>
    <div class="accent-fons-2"></div>

    <main>
        {{-- Logo --}}
        <div class="contenidor-logo">
            <h1 class="text-logo">Muscula<span class="punt-logo">.</span></h1>
            <p class="subtext-logo">Rendiment &amp; Longevitat</p>
        </div>

        {{-- Targeta --}}
        <div class="targeta">
            <div class="capcalera-targeta">
                <h2 class="titol-targeta">Registra't</h2>
                <p class="subtitol-targeta">Crea el teu compte per comencar el teu viatge.</p>
            </div>

            {{-- Form que envia 7 camps al RegisteredUserController de Breeze:
                 - name, email, password, password_confirmation -> taula users (gestionats per Breeze)
                 - dni, data_naixement, telefon -> taula clients (camps que he afegit jo)
                 El controlador crea primer el User i després el Client associat via la relació 1:1.
                 password_confirmation no es guarda enlloc, només serveix per comprovar que l'usuari ha escrit la contrasenya dues vegades igual. --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="graella-formulari">
                    {{-- A cada camp faig el mateix patró:
                         - name="X" defineix la clau amb què el controlador rep el valor ($request->X).
                         - value="{{ old('X') }}" repinta el valor si la validació falla, així l'usuari no torna a escriure-ho tot.
                         - @error('X') mostra el missatge d'error si el validador rebutja aquest camp. --}}
                    {{-- Nom --}}
                    <div class="grup-camp">
                        <label for="name">Nom</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}"
                               placeholder="El teu nom complet" required autofocus
                               class="@error('name') no-valid @enderror"/>
                        @error('name')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="grup-camp">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="hola@exemple.com" required
                               class="@error('email') no-valid @enderror"/>
                        @error('email')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DNI --}}
                    <div class="grup-camp">
                        <label for="dni">DNI</label>
                        <input id="dni" name="dni" type="text" value="{{ old('dni') }}"
                               placeholder="12345678A" required
                               class="@error('dni') no-valid @enderror"/>
                        @error('dni')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Data naixement --}}
                    <div class="grup-camp">
                        <label for="data_naixement">Data de naixement</label>
                        <input id="data_naixement" name="data_naixement" type="date"
                               value="{{ old('data_naixement') }}" required
                               class="@error('data_naixement') no-valid @enderror"/>
                        @error('data_naixement')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telefon (ocupa tot l'ample) --}}
                    <div class="grup-camp" style="grid-column: span 2;">
                        <label for="telefon">Telefon</label>
                        <input id="telefon" name="telefon" type="tel" value="{{ old('telefon') }}"
                               placeholder="+34 600 000 000" required
                               class="@error('telefon') no-valid @enderror"/>
                        @error('telefon')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contrasenya --}}
                    <div class="grup-camp">
                        <label for="password">Contrasenya</label>
                        <input id="password" name="password" type="password"
                               placeholder="••••••••" required
                               class="@error('password') no-valid @enderror"/>
                        @error('password')
                            <p class="missatge-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirmar contrasenya --}}
                    <div class="grup-camp">
                        <label for="password_confirmation">Confirmar contrasenya</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               placeholder="••••••••" required/>
                    </div>
                </div>

                <button class="boto-enviar" type="submit">
                    <span>Registrar-se</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>

                <div class="enllac-peu">
                    Ja tens compte? <a href="{{ route('login') }}">Inicia sessio</a>
                </div>
            </form>
        </div>

        {{-- Decoratius --}}
        <div class="contenidor-decorat">
            <div class="element-decorat">
                <span class="material-symbols-outlined" style="font-size: 2rem;">fitness_center</span>
                <span class="etiqueta-decorat">Forca</span>
            </div>
            <div class="separador-decorat"></div>
            <div class="element-decorat">
                <span class="material-symbols-outlined" style="font-size: 2rem;">monitoring</span>
                <span class="etiqueta-decorat">Analitica</span>
            </div>
            <div class="separador-decorat"></div>
            <div class="element-decorat">
                <span class="material-symbols-outlined" style="font-size: 2rem;">nutrition</span>
                <span class="etiqueta-decorat">Equilibri</span>
            </div>
        </div>
    </main>

    {{-- Imatge de fons (igual que al login) --}}
    <div class="fons-visual">
        <img alt="Interior de gimnas" src="{{ asset('images/ImagenGym2.jpg') }}"/>
        <div class="capa-fons"></div>
    </div>
</body>
</html>
