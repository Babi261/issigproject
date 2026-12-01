<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
  <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/icon type">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/result.css') }}">

    @if (request()->routeIs('affichage.plan'))
      <link rel="stylesheet" href="https://unpkg.com/leaflet@1.2.0/dist/leaflet.css" />
      <link rel="stylesheet" href="{{ asset('leaflet-routing-machine.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/paositra-modern.css') }}">
    <script src="{{ asset('js/jquery.min.js') }}"></script>

  <title>PAOSITRA</title>
</head>
<body class="paositra-ui paositra-admin">
  <header class="navbar navbar-dark sticky-top bg-nav flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="/"> PAOSITRA MALAGASY</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- <input class="form-control form-control-dark w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search"> -->
    <div class="admin-topbar__spacer"></div>
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <div class="admin-logout"><a class="nav-link px-4" href="{{ route('logout') }}" onclick="event.preventDefault();
        document.getElementById('logout-form').submit();"> <i class="bi bi-box-arrow-right"></i> Se déconnecter</a></div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
      </div>
    </div>
  </header>
  
  <div class="container-fluid">
    <div class="row">
      <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
        <div class="position-sticky pt-3 sidebar-sticky">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="{{ route('voirplan')}}">
                <span data-feather="home" class="align-text-bottom"></span>
                <i class="bi bi-layout-text-window-reverse"></i> Plan d'acheminement
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="{{ route('ajout.acheminement')}}">
                <span data-feather="home" class="align-text-bottom"></span>
                <i class="bi bi-plus-square"></i> Ajout PA
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.agence')}}">
                <span data-feather="file" class="align-text-bottom"></span>
                <i class="bi bi-house-door"></i> Agences
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.trajet')}}">
                <span data-feather="users" class="align-text-bottom"></span>
                <i class="bi bi-watch"></i> Temps de trajet
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.transit')}}">
                <span data-feather="bar-chart-2" class="align-text-bottom"></span>
                <i class="bi bi-signpost"></i> Transit
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.parcours')}}">
                <span data-feather="layers" class="align-text-bottom"></span>
                <i class="bi bi-bezier2"></i> Parcours
              </a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link" href="{{ route('responsable.dashboard')}}">
                  <span data-feather="layers" class="align-text-bottom"></span>
                  <i class="bi bi-eye"></i> Consulter les données
                </a>
              </li> --}}
          </ul>
  
          
        </div>
      </nav>
  
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
       @yield('content')
      </main>
    </div>
  </div>
      <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

      <script>
          $('#from-location').on('change', function() {
              let fromValue = $('#from-location').val();
              let options = $('#to-location option').show();
              if( $(this).val() !== '' ){
                  options.siblings('option[value="' + fromValue + '"]').hide()
              }
              });

          $('#to-location').on('change', function() {
                  let toValue = $('#to-location').val();
                  let options = $('#from-location option').show();
                  if( $(this).val() !== '' ){
                      options.siblings('option[value="' + toValue + '"]').hide()
                  }
              });
      </script>

      @if (request()->routeIs('affichage.plan'))
        <script src="https://unpkg.com/leaflet@1.2.0/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
        <script>window.paositraRoutingEndpoint = @json(route('routing.graphhopper'));</script>
        <script src="{{ asset('js/lrm-graphhopper-1.2.0.min.js') }}"></script>
        <script src="{{ asset('js/osmleaflet.js') }}"></script>
      @endif
     
    </body>
</html>


