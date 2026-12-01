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
            </div>  --}}

            <P>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nobis nam voluptatem dicta! Repellendus aut hic dolorum sequi ratione aliquam obcaecati, ullam similique repellat id cum sit ad! Quae, voluptate laudantium.
            Corrupti est minima culpa, autem mollitia sunt. Pariatur molestias aliquid est libero, commodi repellat! Nulla earum omnis quo soluta, minus eveniet voluptatibus cum, ex non reprehenderit quasi explicabo tempora est.
            Dignissimos ullam sint cupiditate. Dolor quos aspernatur nihil, quis nostrum magnam nemo. Quibusdam odit cum officiis quo iure. Dolores optio laboriosam, quibusdam animi dolorum facilis explicabo. Dolorem commodi asperiores perferendis.
            Officiis aliquid sint facilis quos? Veniam voluptatibus culpa, numquam consequuntur suscipit quas cupiditate, nesciunt vel modi, laudantium libero rerum? Non illo alias nobis doloribus officia veritatis saepe totam facere obcaecati.
            Molestiae quam soluta praesentium dicta totam odio enim, fuga, expedita possimus cupiditate distinctio unde nemo voluptate natus harum, similique assumenda iure saepe cum rem! Dolore magnam amet dolores consequuntur voluptates.
            Nobis atque quidem expedita doloribus ab eum culpa ut quibusdam? Quos totam porro quae perferendis, distinctio tempore. Veniam temporibus laboriosam dolores libero vel. Aperiam reprehenderit recusandae labore illo molestiae fugit.
            Deleniti voluptatem doloribus quidem ex enim aspernatur ratione nobis neque cumque, pariatur nostrum debitis eius voluptates distinctio! Voluptates distinctio mollitia, itaque modi, aspernatur labore, quis impedit dolores nesciunt ipsum explicabo.
            Ipsa, cupiditate facilis, recusandae aut iure assumenda distinctio consequatur sed quod magnam odit velit voluptas aliquid minus animi numquam expedita a harum eveniet quas iste? Alias consequatur officia facere odio.
            Cupiditate provident placeat id qui vero odio nostrum maxime unde eaque architecto nemo voluptatum, accusantium accusamus et ipsa possimus! Sunt quis distinctio minus voluptates dolorum minima officiis, iste quidem mollitia?
            Explicabo earum nesciunt neque perspiciatis impedit dolorem quaerat ipsa sit quam. Vel repellendus officiis totam consequatur cumque, labore quia inventore aliquam ut impedit eos provident! Nobis unde officia nemo voluptatibus.
            Aut, quos in molestias sapiente adipisci minus doloribus ut suscipit dolores dignissimos! Accusamus repellendus quasi voluptate ipsum ut illo sunt reprehenderit quam facere? Esse illum, perferendis dolorum minus dolorem corporis.
            Earum amet perferendis atque, velit eius quae provident necessitatibus harum molestias exercitationem id dicta recusandae quis eaque officia minus natus fugit. Sed ducimus, aliquid quod rerum fugit nihil doloribus commodi.
            Libero est autem ut delectus, ea nisi amet in quibusdam eum sit sunt praesentium accusantium cumque maiores ipsam adipisci recusandae id corrupti quos. Nihil similique illum, laboriosam perspiciatis obcaecati velit?
            Facere voluptatem ipsum commodi hic eos error, quod perspiciatis ducimus officiis sapiente illo pariatur aliquid nam optio consequuntur eum dolore beatae at nemo aliquam voluptas, suscipit ab. Quas, quis et.
            Officiis, eveniet facere, modi laudantium placeat neque odio laborum eaque quam nisi, deserunt iure eius. Ab esse autem consequatur, quae dicta quia cum ea ex, accusamus deleniti unde asperiores fugit!
            Praesentium consequatur sunt earum illo. Ipsum libero expedita obcaecati perferendis magni odio pariatur totam ea, quam repellat hic saepe sunt aspernatur nisi dolorem explicabo exercitationem ut iure omnis recusandae atque.
            Eos, eius ullam expedita voluptates eligendi aut quisquam sint officiis maxime delectus quae aliquam laboriosam vitae voluptas? Ut voluptates minus aliquid ab beatae! At tempore aliquid earum? Quos, sapiente obcaecati.
            Soluta, aperiam. Iste perferendis animi quo, vero obcaecati, explicabo dolores commodi enim a culpa nam vitae facilis recusandae nemo delectus tempore corporis sequi natus. Aperiam earum eius deleniti eum reiciendis.
            Blanditiis rem ullam saepe similique corporis est velit. Laborum dolorem natus odio architecto alias provident recusandae voluptatem? Illo, odit quis quam eos laboriosam sint nostrum architecto assumenda recusandae minima deserunt?
            Id, nisi accusantium! Eum omnis voluptatem officiis natus sapiente nulla dolore reprehenderit, praesentium velit sed deserunt odit aliquam pariatur voluptates ea quas fugiat cum? Consequuntur, temporibus omnis! Veritatis, obcaecati et?
            At, distinctio! Commodi reiciendis numquam quas aut enim quibusdam, dolores porro nemo libero voluptate aspernatur omnis. Obcaecati similique, deleniti corrupti minima explicabo esse iste distinctio doloribus nostrum consequatur dolor quaerat!
            Quas quaerat deserunt similique sint numquam in blanditiis magni! Provident dolorum ullam numquam! Dolor tempore at quae nobis cum pariatur culpa optio soluta repellendus eum nesciunt maxime exercitationem, necessitatibus quidem?
            Sequi maxime nisi eaque hic enim consequuntur. Iusto sit est placeat optio veritatis, dolores possimus velit quos distinctio exercitationem voluptatum laboriosam error ab hic non vel. Necessitatibus reiciendis assumenda alias.
            Soluta eaque similique sunt delectus qui, magnam laboriosam distinctio rerum esse dolore veritatis laborum aliquid, reiciendis earum repudiandae atque modi placeat eligendi odit. Quis nobis totam tempora culpa expedita voluptates.
            Dicta, repellat, voluptate harum delectus consequuntur quaerat porro eum obcaecati sequi omnis quo voluptatum laudantium et quas distinctio dolore! Necessitatibus, nulla expedita ipsa nam obcaecati vel amet. Minus, sit praesentium.
            Vitae, quis quasi quidem, adipisci autem incidunt eos animi deleniti dolores officiis labore necessitatibus beatae voluptate eligendi quam libero ex, ratione voluptatum. Ratione veritatis expedita ex iure a doloremque facere!
            Dolore expedita, in quidem assumenda quod, velit minus harum vero quam, tenetur sunt molestiae maxime illo deleniti perferendis nihil pariatur sapiente soluta excepturi reiciendis quo! Vitae, ipsum animi! Odio, vero.
            Nihil enim consequuntur, repellendus distinctio delectus tempora sequi quasi iure facilis reprehenderit blanditiis ullam aperiam cupiditate. Vero eius animi voluptatum accusamus assumenda, quod iusto alias eaque! Expedita magnam consectetur officiis!
            Ut reprehenderit animi dolores distinctio non consectetur blanditiis, unde voluptatum reiciendis! Rem ipsa laudantium explicabo, harum hic porro amet quia. Eius laborum ut fuga, quia atque magni nobis illo harum.
            Mollitia, provident quaerat, magnam autem sint iste aliquam ad quis labore incidunt nihil? Facere, incidunt voluptatum. Dolorem, iste nobis fugiat aliquid hic ducimus maiores dignissimos consequuntur a ipsam. Natus, placeat?
            Adipisci natus soluta reiciendis perferendis, at repellendus voluptas. Provident ullam expedita magnam, repellendus architecto minus neque qui mollitia reiciendis, quam aut maxime autem id? Voluptatibus voluptas fugiat placeat veritatis architecto!
            Velit ullam itaque rem repellendus accusamus illum facilis quae, necessitatibus aspernatur earum iusto adipisci quod atque, magnam delectus laboriosam, beatae fuga voluptatem nam vel. Sit culpa fugit iste blanditiis aperiam?
            Minus architecto labore tempora, quos vitae asperiores quasi reiciendis debitis minima illum nemo repudiandae nobis eligendi placeat ullam aspernatur neque dolore perspiciatis laborum nostrum? Optio, officiis neque. Dolorem, at optio.
            Dolores consectetur dolorem aliquam numquam, quidem culpa iusto excepturi facilis voluptate tempore, recusandae, nulla eos distinctio? Veritatis reiciendis architecto consequuntur quasi totam voluptas, perferendis ipsa aut dicta recusandae! Voluptatem, ex.
            Nisi ad dolore iure quia! Corporis, quidem incidunt, temporibus deserunt vel, voluptatibus est ipsum error fugit inventore sunt nobis nostrum provident. Quidem tempore excepturi adipisci, est magnam aperiam laudantium ex.
            Minus excepturi obcaecati et? Sed deserunt eaque facilis non corrupti aliquid magnam perspiciatis cupiditate debitis velit harum officia nisi animi dolorem pariatur fugit, earum placeat! Molestias harum qui aut quisquam!
            Laborum autem velit expedita esse. Perspiciatis odit distinctio accusamus repellat unde magnam blanditiis et, dolore illum reprehenderit eaque atque cupiditate nulla quam pariatur fugit ullam nemo nostrum suscipit corporis dolores.
            Reprehenderit, quos repudiandae beatae facere necessitatibus tempora numquam vitae, aut cum quo repellendus delectus labore id. Consequuntur dolore qui, laborum earum laboriosam explicabo, neque doloremque atque, in fugiat autem labore!
            A temporibus autem repudiandae, eaque beatae aperiam optio tempora repellat doloribus officia earum explicabo non voluptate blanditiis qui ullam amet iure vitae placeat. Dolor hic aliquid eveniet eos ad laudantium.
            Adipisci natus dolorum molestias debitis. Voluptatibus perspiciatis odio quisquam itaque consequatur! Consectetur aperiam ipsum illo sit pariatur eaque quisquam fuga, similique quasi modi libero soluta, cupiditate labore praesentium veritatis ab?
            Earum ad odit dolores minus hic. Ipsa illo asperiores vel totam nulla, neque dolorum impedit dicta consequuntur laudantium. Exercitationem ipsam repellendus doloribus temporibus voluptates odio reprehenderit deserunt consequuntur pariatur id?
            Vero, corrupti ut, cumque, necessitatibus pariatur voluptatibus architecto harum odit quisquam possimus iure. Deleniti cupiditate natus eos voluptatum. Quos quia asperiores laudantium labore tenetur nobis assumenda laboriosam dolore minus ipsam?
            Magnam numquam, voluptates eius ipsa obcaecati odio officiis expedita doloremque beatae corrupti, autem magni nemo cum, aliquam iure eaque dolores ex nihil rerum? Eligendi, libero commodi. Maiores suscipit cumque dolor.
            Ut esse adipisci soluta ipsum alias doloremque architecto. Quasi nam modi voluptas iure laborum? Qui ipsam officia, debitis dolores voluptas sequi consequuntur consequatur dicta reiciendis impedit tempore soluta odio deleniti!
            Eos ipsa enim aperiam beatae repellat, nam, voluptatem porro cum odio sit sed ut. Nisi ducimus distinctio quia, ex doloribus impedit similique necessitatibus, dignissimos aspernatur nihil aliquid cupiditate accusamus cum.
            Aspernatur, magni? Facilis pariatur odit esse nisi a aliquam exercitationem, consequatur quidem non laudantium, doloribus, et quasi deleniti nesciunt! Saepe, natus. Repellat similique molestias autem laboriosam quis. Ducimus, voluptatibus nostrum!
            Reiciendis eligendi voluptatem atque quis praesentium, incidunt dolor id? Reiciendis dolores recusandae, fugit ea nemo veritatis ratione repellendus voluptate eaque possimus iusto! Iste quisquam quos molestias rerum? Nemo, facilis aut!
            Assumenda consequatur ea numquam qui in reprehenderit provident similique tempore nam veritatis, rem, et minima suscipit dolorum libero dicta accusamus dolores vero natus, itaque inventore aspernatur minus vel. Exercitationem, aut.
            Atque porro perferendis recusandae asperiores sapiente expedita, omnis, soluta quisquam inventore, consequatur numquam repellendus odit laudantium natus. Aut excepturi incidunt ipsam, molestias, impedit, maiores delectus rem iure ullam saepe doloribus?
            Quisquam ipsam architecto optio adipisci, consectetur porro, distinctio neque enim ex, ducimus voluptates delectus ea nesciunt officiis! Voluptatem quaerat voluptas ut itaque quia, quod, explicabo ex similique, omnis saepe odio!</P>
          </main>
        


    </div>
      <footer class="" style="background-color: rgb(211, 60, 60); margin-top: 8px;  text-align: center;">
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


