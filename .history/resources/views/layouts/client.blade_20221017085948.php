<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="clientcss/client.css">
    <link rel="stylesheet" href="clientcss/resultat.css">
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">

    {{-- <link rel="stylesheet" href="css/result.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">
    {{-- <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.Default.css" /> --}}

    <title>PAOSITRA</title>
</head>


<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-md fixed-top" style="background-color: #fed500;">
            <div class="container">
              <div id="logopaositra">
                <b><a class="navbar-brand" href="#" style="color: rgb(71, 71, 71); font-family: Roboto;">PAOSITRA MALAGASY</a></b>
              </div>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarCollapse" style="flex-grow: 0 !important">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{route('formulaire.client')}}">ACHEMINEMENT</a>
                </li>
                  {{-- <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">AGENCE</a>
                  </li> --}}
                  <li class="nav-item">
                    <a class="nav-link active" href="#">MAP</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link active" href="#">AIDE</a>
                  </li>
                  
                      
                  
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
                    <a class="nav-link active"  href="{{ route('login') }}">SE CONNECTER</a>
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

          {{-- <main class="container-fluid">
            <div class="container">
                @yield('content')
            </div>
          </main> --}}

          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia nostrum illum voluptate odio, voluptas ducimus est debitis obcaecati porro explicabo necessitatibus animi nemo provident vitae in temporibus deleniti voluptatibus fugit?</p>
    </div>
      <footer class="" style=" position: fixed; bottom: 0 !important; width: 100%; background-color: rgb(211, 60, 60);">
        <div class="col-md-4 d-flex align-items-center">
          <span class="mb-3 mb-md-0 text-muted" style="color: black !important;">&copy; 2022 Issig, Infocentre</span>
        </div>    
        <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
          <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#twitter"/></svg></a></li>
          <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#instagram"/></svg></a></li>
          <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#facebook"/></svg></a></li>
        </ul>
      </footer>


      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.js"></script>
      <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-map.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
      <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-routing.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
      <script src="js/mapleaf.js"></script> 
</body>
</html>


