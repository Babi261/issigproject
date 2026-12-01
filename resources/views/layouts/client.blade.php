<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('clientcss/client.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    @if (request()->routeIs('affichage.map', 'affichage.resultat'))
        <link rel="stylesheet" href="{{ asset('leaflet-routing-machine.css') }}">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.2.0/dist/leaflet.css">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/paositra-modern.css') }}">
    <link rel="stylesheet" href="{{ asset('css/resultat.css') }}">
    <title>Paositra Malagasy</title>
</head>
<body class="paositra-ui paositra-client">
    <header class="site-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="site-brand" href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="">
                    <span>PAOSITRA MALAGASY<small>Le service postal, plus proche de vous</small></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('formulaire.client') ? 'active' : '' }}" href="{{ route('formulaire.client') }}" @if (request()->routeIs('formulaire.client')) aria-current="page" @endif>Acheminement</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('affichage.map') ? 'active' : '' }}" href="{{ route('affichage.map') }}" @if (request()->routeIs('affichage.map')) aria-current="page" @endif>Carte des agences</a>
                        </li>
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                                    <li><a class="nav-link" href="#profile" data-bs-toggle="modal" data-bs-target="#profile"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                                    <li>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button class="nav-link text-start" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Se déconnecter</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Se connecter</a></li>
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif>Créer un compte</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="site-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <span>&copy; {{ date('Y') }} Paositra Malagasy</span>
        <ul class="nav">
            <li class="nav-item"><a href="https://www.facebook.com/PaositraMalagasy" aria-label="Facebook Paositra Malagasy"><i class="bi bi-facebook"></i></a></li>
            <li class="nav-item"><a href="https://twitter.com/paositra" aria-label="Twitter Paositra Malagasy"><i class="bi bi-twitter"></i></a></li>
        </ul>
    </footer>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/fromto.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @if (request()->routeIs('affichage.map', 'affichage.resultat'))
        <script src="https://unpkg.com/leaflet@1.2.0/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
        <script>window.paositraRoutingEndpoint = @json(route('routing.graphhopper'));</script>
        <script src="{{ asset('js/lrm-graphhopper-1.2.0.min.js') }}"></script>
        <script src="{{ asset('js/osmleaflet.js') }}"></script>
    @endif
    <script src="{{ asset('js/more.js') }}"></script>

    @auth
        <div class="modal fade" id="profile" tabindex="-1" aria-labelledby="profileTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profileTitle">Mon profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <img src="{{ asset('img/utilisateur.png') }}" class="rounded-circle mb-3" alt="" width="68" height="68">
                        <h4>{{ Auth::user()->name }}</h4>
                        <p class="mb-0">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</body>
</html>
