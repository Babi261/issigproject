<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/paositra-modern.css') }}">
    <title>Paositra Malagasy</title>
</head>
<body class="paositra-ui paositra-public">
    <header class="menu">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="site-brand" href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="">
                    <span>PAOSITRA MALAGASY<small>Le service postal, plus proche de vous</small></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavigation" aria-controls="publicNavigation" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="publicNavigation">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="{{ route('formulaire.client') }}">Acheminement</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('affichage.map') }}">Carte des agences</a></li>
                        @if (Auth::check() && Auth::user()->hasRole('responsable'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Gestion</a></li>
                        @endif
                        @auth
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="nav-link" type="submit">Se déconnecter</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Se connecter</a></li>
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Créer un compte</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer id="footer">
        &copy; {{ date('Y') }} Paositra Malagasy
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
