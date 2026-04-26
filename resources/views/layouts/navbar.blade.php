{{--
    Navbar compartit. Mostro enllaços diferents segons si l'usuari està
    loguejat o no, i si és l'admin o un client. Així reaprofito el mateix
    component a totes les vistes sense haver de duplicar codi.
--}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        {{-- El logo també canvia: si és admin l'envio al panell d'admin, si és client al seu dashboard, i si no està loguejat al landing. --}}
        @auth
            @if(Auth::user()->email === 'admin@admin.cat')
                <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Muscula Admin</a>
            @else
                <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Muscula</a>
            @endif
        @else
            <a class="navbar-brand fw-bold" href="/">Muscula</a>
        @endauth

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
                {{-- La variable $pagina la passo des de cada controlador per marcar amb 'active' la pestanya actual. --}}
                <ul class="navbar-nav me-auto">
                    @if(Auth::user()->email === 'admin@admin.cat')
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'admin-dashboard') active @endif" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'categorias') active @endif" href="{{ route('admin.categorias.index') }}">Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'admin-exercicis') active @endif" href="{{ route('admin.exercicis.index') }}">Exercicis</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'dashboard') active @endif" href="{{ route('dashboard') }}">Inici</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'exercicis') active @endif" href="{{ route('exercicis.index') }}">Exercicis</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(isset($pagina) && $pagina === 'rutines') active @endif" href="{{ route('rutines.index') }}">Les meves rutines</a>
                        </li>
                    @endif
                </ul>

                {{-- Dropdown amb el nom de l'usuari. Conté l'enllaç al perfil i el botó de logout --}}
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Editar perfil</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Tancar sessio</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar sessio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Registrar-se</a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>
