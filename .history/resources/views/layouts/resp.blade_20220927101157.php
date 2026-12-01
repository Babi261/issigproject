<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="bootstrap/bootstrap.min.css">

    <!-- Custom styles for this template -->
    <link href="css/dashboard.css" rel="stylesheet">
    {{-- <link rel="stylesheet" href="css/virtual-select.min.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/css/bootstrap-multiselect.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/css/bootstrap-multiselect.css"> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script> 
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css" integrity="sha512-mR/b5Y7FRsKqrYZou7uysnOdCIJib/7r5QeJMFvLNHNhtye3xJp1TdJVPLtetkukFn227nKpXD9OjUc09lx97Q==" crossorigin="anonymous"
  referrerpolicy="no-referrer" /> --}}
    
  <title>Dashboard</title>
</head>
<body>
  <header class="navbar navbar-dark sticky-top bg-nav flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">PAOSITRA MALAGASY</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- <input class="form-control form-control-dark w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search"> -->
    <div class="form-control form-control-dark w-100 rounded-0 border-0"></div>
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <a class="nav-link px-4"href="{{ route('logout') }}" onclick="event.preventDefault();
        document.getElementById('logout-form').submit();" style="color: whitesmoke !important">Se déconnecter</a>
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
                Voir PA
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="{{ route('ajout.acheminement')}}">
                <span data-feather="home" class="align-text-bottom"></span>
                Plan d'acheminement
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.agence')}}">
                <span data-feather="file" class="align-text-bottom"></span>
                Agences
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.trajet')}}">
                <span data-feather="users" class="align-text-bottom"></span>
                Temps de trajet
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.transit')}}">
                <span data-feather="bar-chart-2" class="align-text-bottom"></span>
                Transit
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('ajout.parcours')}}">
                <span data-feather="layers" class="align-text-bottom"></span>
                Parcours
              </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('map')}}">
                  <span data-feather="layers" class="align-text-bottom"></span>
                  Map
                </a>
              </li>
          </ul>
  
          
        </div>
      </nav>
  
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
       @yield('content')
      </main>
    </div>
  </div>


  <script src="js/virtual-select.min.js"></script>
  <script>
    VirtualSelect.init({ 
  ele: 'select' 
                      });
  </script>




      <script src="js/bootstrap.bundle.min.js"></script>
      {{-- <script src="js/bootstrap-select.min.js"></script> --}}
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/js/bootstrap-multiselect.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/1.1.2/js/bootstrap-multiselect.js"></script>
      {{-- <script src="js/dashboard.js"></script> --}}
        <!-- <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script><script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script><script src="dashboard.js"></script> -->
    </body>
</html>


