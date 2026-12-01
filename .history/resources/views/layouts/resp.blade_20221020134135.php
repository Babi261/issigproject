<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
  <link rel="icon" href="img/logo.png" type="image/icon type">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">

    <!-- Custom styles for this template -->
    <link href="css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="css/result.css">

    {{-- mapquest API --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.Default.css" />
    {{-- mapquest API --}}

    {{-- osm --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.2.0/dist/leaflet.css" />
    <link rel="stylesheet" href="leaflet-routing-machine.css" />
    {{-- osm --}}

    <style>
      
      .leaflet-touch .leaflet-control-layers, .leaflet-touch .leaflet-bar {
        border: 2px solid rgba(0,0,0,0.2);
        background-clip: padding-box;
        display: none !important;
    }
    </style>


  <title>PAOSITRA</title>
</head>
<body>
  <header class="navbar navbar-dark sticky-top bg-nav flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="/dashboard"> PAOSITRA MALAGASY</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- <input class="form-control form-control-dark w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search"> -->
    <div class="form-control form-control-dark w-100 rounded-0 border-0"></div>
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <div class="m-1" style="background-color: #e3161b; border-radius: 6px;"><a class="nav-link px-4"href="{{ route('logout') }}" onclick="event.preventDefault();
        document.getElementById('logout-form').submit();" style="color: whitesmoke !important"> <i class="bi bi-box-arrow-right"></i> Se déconnecter</a></div>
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
                <a class="nav-link" href="{{ route('dashboard.modification')}}">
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
      <script src="js/bootstrap.bundle.min.js"></script>

      <script src="js/jquery.min.js"></script>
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

      {{-- mapquest --}}
      {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.js"></script>
      <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-map.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
      <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-routing.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
      <script src="js/mapleaf.js"></script>  --}}
      {{-- mapquest --}}

      {{-- osm --}}
      <script src="https://unpkg.com/leaflet@1.2.0/dist/leaflet.js"></script>
      <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
      <script src="js/lrm-graphhopper-1.2.0.min.js"></script>
      <script src="js/osmleaflet.js"></script>
      {{-- osm --}}
     
    </body>
</html>


