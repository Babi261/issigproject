<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="clientcss/client.css">
    <link rel="stylesheet" href="clientcss/resultat.css">
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">

    {{-- osm --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.2.0/dist/leaflet.css" />
    <link rel="stylesheet" href="leaflet-routing-machine.css" />
    {{-- osm --}}

    {{-- mapquest --}}
    {{-- <link rel="stylesheet" href="css/result.css"> --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.css" /> --}}
    {{-- mapquest --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">

    <style>
      .leaflet-touch .leaflet-control-layers, .leaflet-touch .leaflet-bar {
        border: 2px solid rgba(0,0,0,0.2);
        background-clip: padding-box;
        display: none !important;
    }
    </style>
          <script>
            function voir01() {
                var x = document.getElementById("more01");
                var y = document.getElementById("voirplus");
    
                if (x.style.display === "none") {
                    x.style.display = "block";
                    y.textContent = 'VOIR MOINS';
                } else {
                    x.style.display = "none";
                    y.textContent = 'VOIR PLUS';
                }
            }

            function voir02() {
                var x = document.getElementById("more02");
                var y = document.getElementById("voirplus02");
    
                if (x.style.display === "none") {
                    x.style.display = "block";
                    y.textContent = 'MASQUER';
                } else {
                    x.style.display = "none";
                    y.textContent = 'VOIR SUR MAP';
                }
            }
            
          </script>
    <title>PAOSITRA</title>
</head>


<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-md fixed-top" style="background-color: #fed500;">
            <div class="container">
              <div id="logopaositra">
                <b><a class="navbar-brand" href="{{url('/client')}}" style="color: rgb(54, 54, 54); font-family: Roboto;">PAOSITRA MALAGASY</a></b>
              </div>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarCollapse" style="flex-grow: 0 !important">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                  {{-- <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#" style="font-family: Open Sans;">Accueil</a>
                 </li> --}}
                <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{route('formulaire.client')}}" style="font-family: Open Sans;">Acheminement</a>
                </li>
                  {{-- <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">AGENCE</a>
                  </li> --}}
                  <li class="nav-item">
                    <a class="nav-link active" href="{{route('affichage.map')}}" style="font-family: Open Sans;">Map</a>
                  </li>
                  {{-- <li class="nav-item">
                    <a class="nav-link active" href="#" style="font-family: Open Sans;">Aide</a>
                  </li> --}}

                  {{-- @if (Route::has('login')) --}}
                  {{-- @auth --}}
                  {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">SE DECONNECTER</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                    </form>
                  </li> --}}
                  {{-- @else --}}
                  <li class="nav-item">
                    <a class="nav-link active"  href="{{ route('login') }}" style="font-family: Open Sans">Se connecter</a>
                  </li>
                  {{-- @if (Route::has('register')) --}}
                  {{-- <li class="nav-item">
                    <a class="nav-link active"  href="{{ route('register') }}">S'INSCRIRE</a>
                  </li> --}}
                  {{-- @endif --}}
                {{-- @endauth --}}
                {{-- @endif --}}
                
                </ul>
              </div>
            </div>
          </nav>

          <main class="container-fluid">
            <div class="container">
                @yield('content')
            </div> 
          </main>
        


    </div>
      <footer style="background-color: rgb(233, 233, 233); margin-top: 8px;">
          <span style="color: black !important; text-align: left !important;">&copy; 2022 PAOSITRA MALAGASY</span>
        <ul class="nav justify-content-center d-flex">
          <li class="ms-3"><a class="text-muted" href="https://www.facebook.com/PaositraMalagasy"><i style="color: #212481" class="bi bi-facebook"></i></a></li>
          <li class="ms-3"><a class="text-muted" href="https://twitter.com/paositra"><i style="color: #212481" class="bi bi-twitter"></i></a></li>
          {{-- <li class="ms-3"><a class="text-muted" href="#"><i style="color: #212481" class="bi bi-instagram"></i></a></li> --}}
        </ul>
      </footer>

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
      <script src="js/bootstrap.bundle.min.js"></script>
      {{-- osm --}}
      <script src="https://unpkg.com/leaflet@1.2.0/dist/leaflet.js"></script>
      <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
      <script src="js/lrm-graphhopper-1.2.0.min.js"></script>
      <script src="js/osmleaflet.js"></script>
      <script src="https://unpkg.com/lrm-graphhopper@1.3.0/src/L.Routing.GraphHopper.js"></script>
      <script src="http://www.liedman.net/lrm-graphhopper/dist/lrm-graphhopper-1.2.0.min.js"></script>
      {{-- osm --}}

      {{-- mapquest --}}
            {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.js"></script> --}}
            {{-- <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-map.js?key=HbRRcgivPpJVT3kze7waG1my8Tmspdom"></script> --}}
            {{-- <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-routing.js?key=HbRRcgivPpJVT3kze7waG1my8Tmspdom"></script> --}}
            {{-- <script src="js/mapleaf.js"></script>   --}}
            {{-- <script src="js/clientjs.js"></script> --}}
      {{-- mapquest --}}
</body>
</html>


