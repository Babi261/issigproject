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

          <main class="container-fluid">
            {{-- <div class="container">
                @yield('content')
            </div> --}}
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugiat libero, omnis delectus veritatis earum placeat mollitia architecto quibusdam iure, aliquid est, optio eaque nulla distinctio incidunt perspiciatis corporis autem odit.
              Nihil molestiae voluptatibus nisi incidunt esse praesentium, dolor, nesciunt suscipit fugit tenetur voluptates eius, rem provident optio velit sit vel inventore et ullam tempore. Nobis nesciunt assumenda dolorum quas recusandae.
              Blanditiis expedita eos quasi cum fugiat obcaecati modi nihil, tempora consectetur suscipit ullam adipisci sint voluptates eligendi! Qui, debitis natus itaque rem vitae voluptatum eligendi dicta quae facilis, dolorum neque!
              Non quae, tempora ad rem provident facilis enim corporis assumenda, minus necessitatibus delectus eos porro repellat consequuntur, placeat adipisci! Possimus adipisci, deserunt obcaecati enim ex ipsa animi hic perspiciatis perferendis.
              Neque praesentium aspernatur nobis? Iure doloremque debitis, impedit quia neque saepe numquam totam qui tempore asperiores cumque veritatis, provident quis, ullam deserunt obcaecati temporibus. Dolore iusto inventore culpa quaerat asperiores!
              Excepturi itaque quos minima, impedit et dolorum animi eaque. Laborum ducimus tempora et nemo vero soluta doloribus deleniti accusamus itaque nulla eaque, magnam, officiis nam fugit enim assumenda eius numquam!
              Vel numquam nihil deserunt blanditiis officiis quia quasi dignissimos iste, eius minus at voluptatum id illum nesciunt exercitationem quidem. Error quaerat aliquam dolorem magni ex voluptate possimus facilis recusandae at.
              Repellendus culpa illo, placeat tempore voluptates natus sunt, assumenda iure quia, fugiat quod laudantium tempora tenetur quae delectus quis quidem at ipsam. Nihil beatae voluptas quos illo facilis doloremque necessitatibus?
              Inventore illum incidunt error distinctio voluptatibus provident sunt dicta, consequatur, officiis suscipit soluta ea aliquam dolor atque enim nobis corrupti porro impedit iure et? Dolor et ab corporis dolores cum.
              A fugit ab, rem distinctio quis obcaecati temporibus quod odio illo ut nam nostrum culpa quibusdam aperiam esse facilis sit. Quaerat maiores facilis ratione nihil officia atque vitae aliquid provident!</p>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia nostrum illum voluptate odio, voluptas ducimus est debitis obcaecati porro explicabo necessitatibus animi nemo provident vitae in temporibus deleniti voluptatibus fugit?</p>
              <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugiat libero, omnis delectus veritatis earum placeat mollitia architecto quibusdam iure, aliquid est, optio eaque nulla distinctio incidunt perspiciatis corporis autem odit.
                Nihil molestiae voluptatibus nisi incidunt esse praesentium, dolor, nesciunt suscipit fugit tenetur voluptates eius, rem provident optio velit sit vel inventore et ullam tempore. Nobis nesciunt assumenda dolorum quas recusandae.
                Blanditiis expedita eos quasi cum fugiat obcaecati modi nihil, tempora consectetur suscipit ullam adipisci sint voluptates eligendi! Qui, debitis natus itaque rem vitae voluptatum eligendi dicta quae facilis, dolorum neque!
                Non quae, tempora ad rem provident facilis enim corporis assumenda, minus necessitatibus delectus eos porro repellat consequuntur, placeat adipisci! Possimus adipisci, deserunt obcaecati enim ex ipsa animi hic perspiciatis perferendis.
                Neque praesentium aspernatur nobis? Iure doloremque debitis, impedit quia neque saepe numquam totam qui tempore asperiores cumque veritatis, provident quis, ullam deserunt obcaecati temporibus. Dolore iusto inventore culpa quaerat asperiores!
                Excepturi itaque quos minima, impedit et dolorum animi eaque. Laborum ducimus tempora et nemo vero soluta doloribus deleniti accusamus itaque nulla eaque, magnam, officiis nam fugit enim assumenda eius numquam!
                Vel numquam nihil deserunt blanditiis officiis quia quasi dignissimos iste, eius minus at voluptatum id illum nesciunt exercitationem quidem. Error quaerat aliquam dolorem magni ex voluptate possimus facilis recusandae at.
                Repellendus culpa illo, placeat tempore voluptates natus sunt, assumenda iure quia, fugiat quod laudantium tempora tenetur quae delectus quis quidem at ipsam. Nihil beatae voluptas quos illo facilis doloremque necessitatibus?
                Inventore illum incidunt error distinctio voluptatibus provident sunt dicta, consequatur, officiis suscipit soluta ea aliquam dolor atque enim nobis corrupti porro impedit iure et? Dolor et ab corporis dolores cum.
                A fugit ab, rem distinctio quis obcaecati temporibus quod odio illo ut nam nostrum culpa quibusdam aperiam esse facilis sit. Quaerat maiores facilis ratione nihil officia atque vitae aliquid provident!</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia nostrum illum voluptate odio, voluptas ducimus est debitis obcaecati porro explicabo necessitatibus animi nemo provident vitae in temporibus deleniti voluptatibus fugit?</p>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugiat libero, omnis delectus veritatis earum placeat mollitia architecto quibusdam iure, aliquid est, optio eaque nulla distinctio incidunt perspiciatis corporis autem odit.
                  Nihil molestiae voluptatibus nisi incidunt esse praesentium, dolor, nesciunt suscipit fugit tenetur voluptates eius, rem provident optio velit sit vel inventore et ullam tempore. Nobis nesciunt assumenda dolorum quas recusandae.
                  Blanditiis expedita eos quasi cum fugiat obcaecati modi nihil, tempora consectetur suscipit ullam adipisci sint voluptates eligendi! Qui, debitis natus itaque rem vitae voluptatum eligendi dicta quae facilis, dolorum neque!
                  Non quae, tempora ad rem provident facilis enim corporis assumenda, minus necessitatibus delectus eos porro repellat consequuntur, placeat adipisci! Possimus adipisci, deserunt obcaecati enim ex ipsa animi hic perspiciatis perferendis.
                  Neque praesentium aspernatur nobis? Iure doloremque debitis, impedit quia neque saepe numquam totam qui tempore asperiores cumque veritatis, provident quis, ullam deserunt obcaecati temporibus. Dolore iusto inventore culpa quaerat asperiores!
                  Excepturi itaque quos minima, impedit et dolorum animi eaque. Laborum ducimus tempora et nemo vero soluta doloribus deleniti accusamus itaque nulla eaque, magnam, officiis nam fugit enim assumenda eius numquam!
                  Vel numquam nihil deserunt blanditiis officiis quia quasi dignissimos iste, eius minus at voluptatum id illum nesciunt exercitationem quidem. Error quaerat aliquam dolorem magni ex voluptate possimus facilis recusandae at.
                  Repellendus culpa illo, placeat tempore voluptates natus sunt, assumenda iure quia, fugiat quod laudantium tempora tenetur quae delectus quis quidem at ipsam. Nihil beatae voluptas quos illo facilis doloremque necessitatibus?
                  Inventore illum incidunt error distinctio voluptatibus provident sunt dicta, consequatur, officiis suscipit soluta ea aliquam dolor atque enim nobis corrupti porro impedit iure et? Dolor et ab corporis dolores cum.
                  A fugit ab, rem distinctio quis obcaecati temporibus quod odio illo ut nam nostrum culpa quibusdam aperiam esse facilis sit. Quaerat maiores facilis ratione nihil officia atque vitae aliquid provident!</p>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia nostrum illum voluptate odio, voluptas ducimus est debitis obcaecati porro explicabo necessitatibus animi nemo provident vitae in temporibus deleniti voluptatibus fugit?</p>
                  <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugiat libero, omnis delectus veritatis earum placeat mollitia architecto quibusdam iure, aliquid est, optio eaque nulla distinctio incidunt perspiciatis corporis autem odit.
                    Nihil molestiae voluptatibus nisi incidunt esse praesentium, dolor, nesciunt suscipit fugit tenetur voluptates eius, rem provident optio velit sit vel inventore et ullam tempore. Nobis nesciunt assumenda dolorum quas recusandae.
                    Blanditiis expedita eos quasi cum fugiat obcaecati modi nihil, tempora consectetur suscipit ullam adipisci sint voluptates eligendi! Qui, debitis natus itaque rem vitae voluptatum eligendi dicta quae facilis, dolorum neque!
                    Non quae, tempora ad rem provident facilis enim corporis assumenda, minus necessitatibus delectus eos porro repellat consequuntur, placeat adipisci! Possimus adipisci, deserunt obcaecati enim ex ipsa animi hic perspiciatis perferendis.
                    Neque praesentium aspernatur nobis? Iure doloremque debitis, impedit quia neque saepe numquam totam qui tempore asperiores cumque veritatis, provident quis, ullam deserunt obcaecati temporibus. Dolore iusto inventore culpa quaerat asperiores!
                    Excepturi itaque quos minima, impedit et dolorum animi eaque. Laborum ducimus tempora et nemo vero soluta doloribus deleniti accusamus itaque nulla eaque, magnam, officiis nam fugit enim assumenda eius numquam!
                    Vel numquam nihil deserunt blanditiis officiis quia quasi dignissimos iste, eius minus at voluptatum id illum nesciunt exercitationem quidem. Error quaerat aliquam dolorem magni ex voluptate possimus facilis recusandae at.
                    Repellendus culpa illo, placeat tempore voluptates natus sunt, assumenda iure quia, fugiat quod laudantium tempora tenetur quae delectus quis quidem at ipsam. Nihil beatae voluptas quos illo facilis doloremque necessitatibus?
                    Inventore illum incidunt error distinctio voluptatibus provident sunt dicta, consequatur, officiis suscipit soluta ea aliquam dolor atque enim nobis corrupti porro impedit iure et? Dolor et ab corporis dolores cum.
                    A fugit ab, rem distinctio quis obcaecati temporibus quod odio illo ut nam nostrum culpa quibusdam aperiam esse facilis sit. Quaerat maiores facilis ratione nihil officia atque vitae aliquid provident!</p>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia nostrum illum voluptate odio, voluptas ducimus est debitis obcaecati porro explicabo necessitatibus animi nemo provident vitae in temporibus deleniti voluptatibus fugit?</p>
          </main>
        


    </div>
      <footer class="" style=" position: sticky; bottom: 0 !important; min-height: 15px; background-color: rgb(211, 60, 60);">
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


