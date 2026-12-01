<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="cssmenu/css/style.css">
    <link rel="stylesheet" href="cssmenu/fonts/icomoon/style.css">
     <link rel="stylesheet" href="cssmenu/css/owl.carousel.min.css">
     <link rel="stylesheet" href="cssmenu/css/bootstrap.min.css">
    <title>PAOSITRA</title>
</head>
<body>
    <header class="site-navbar js-sticky-header site-navbar-target" role="banner">

        <div class="container">
          <div class="row align-items-center position-relative">
    
    
            <div class="site-logo">
              <a href="index.html" class="text-black"><span class="text-primary"><img src="cssmenu/images/logo.png" alt="" width="90" height="85"></a>
            </div>
    
            <div class="col-12">
              <nav class="site-navigation text-right ml-auto " role="navigation">
    
                <ul class="site-menu main-menu js-clone-nav ml-auto d-none d-lg-block">
                  {{-- <li><a href="#home-section" class="nav-link">ACCUEIL</a></li> --}}
                  <li><a href="{{ url('/depot') }}" class="nav-link">DEPOT</a></li>
                  <li><a href="{{ url('/colis') }}" class="nav-link">SUIVRE COLIS</a></li>
                  {{-- <li><a href="{{ url('/agences') }}" class="nav-link">NOS AGENCES</a></li> --}}
    
                  @if (Route::has('login'))
                  <li class="has-children">
                    @auth
                        
                        <li><a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();">LOG OUT</a></li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                    @else
                    <a href="{{ route('login') }}" class="nav-link">LOGIN</a>
                    @if (Route::has('register'))
                    <ul class="dropdown arrow-top">
                      <li><a href="{{ route('register') }}" class="nav-link">REGISTER</a></li>
                    </ul>
                    @endif
                    @endauth
                  </li>
                  {{-- @endif --}}
                </ul>
              </nav>
    
            </div>
    
            <div class="toggle-button d-inline-block d-lg-none"><a href="#" class="site-menu-toggle py-5 js-menu-toggle text-black"><span class="icon-menu h3"></span></a></div>
    
          </div>
        </div>
      </header>
</body>
</html>


