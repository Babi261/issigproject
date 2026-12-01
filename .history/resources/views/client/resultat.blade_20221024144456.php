@extends('layouts.client')

@section('content')
@foreach ($acheminements as $acheminement)
<input type="hidden" id="lat" value="{{$latitude}}">
<input type="hidden" id="long" value="{{$longitude}}">
<input type="hidden" id="contact" value="{{$contact}}">
<input type="hidden" id="lieux" value="{{$lieux}}">
<input type="hidden" id="latstart" value="{{$acheminement->trajet->agencedepot->lat}}">
<input type="hidden" id="longstart" value="{{$acheminement->trajet->agencedepot->long}}">
<input type="hidden" id="latend" value="{{$acheminement->trajet->agencedestination->lat}}">
<input type="hidden" id="longend" value="{{$acheminement->trajet->agencedestination->long}}">
    <div class="pt-4 mb-3">
        <h2 style="text-align: center; font-family: Roboto; color: #444444;" id="titre"><b>PLAN D'ACHEMINEMENT</b></h2>
    </div>
    
    <div class="row pt-4 mb-4 border rounded" style="background-color: whitesmoke;">
        <div class="d-flex justify-content-center" id="lasagrid">
                <div class="col-sm-6">
                    <div class=" mb-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white;"><i class="bi bi-align-start"></i> Agence de dépôt</h4>
                    </div>
                    <div class="pt-2" style="border-radius: 6px;">
                        <h5 style="text-align: center;">{{$acheminement->trajet->agencedepot->lieu}} - {{$acheminement->trajet->agencedepot->dirpm}}</h5>
                        <h5 style="text-align: center;"><i class="bi bi-telephone-fill"></i>  {{$acheminement->trajet->agencedepot->contact}} </h5>
                    </div>
                </div>
                <div class="col-sm-6" id="milapt">
                    <div class="mb-2 mx-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white; ">Agence de déstination <i class="bi bi-align-end"></i></h4>
                    </div>
                    <div class="pt-2 mx-2 p-3" style=" border-radius: 6px;">
                        <h5 style="text-align: center;">{{$acheminement->trajet->agencedestination->lieu}} - {{$acheminement->trajet->agencedestination->dirpm}}</h5>
                        <h5 style="text-align: center;"><i class="bi bi-telephone-fill"></i>  {{$acheminement->trajet->agencedestination->contact}} </h5>
                    </div>
                </div>
        </div>
    </div>
    <hr>
    <div class="row border rounded p-4" style="background-color: whitesmoke;">
        <div class="col-sm-4" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center;"><i class="bi bi-calendar-minus"></i> Date de dépôt</h4>
            </div>
            <div class="pt-4">
                <h5 style="text-align: center; text-transform: capitalize;">{{$datedep}}</h5>
            </div>
        </div>
        
        <div class="col-sm-4" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center;"><i class="bi bi-calendar"></i> Date de départ</h4>
                
            </div>
            <div class="pt-4">
                <h5 style="text-align: center; text-transform: capitalize;" >{{$datedepart}}</h5>
            </div>
        </div>

        <div class="col-sm-4">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center; ;"><i class="bi bi-calendar-check"></i> Date de livraison</h4>
                
            </div>
            <div class="pt-4">
                <h5 style="text-align: center; text-transform: capitalize;" >{{$datelivs}}</h5>
            </div>
        </div>
    </div>

    <div class="row pt-4 d-flex justify-content-center p-4">
        <div class="col-sm-6 d-flex justify-content-center">
            <button class="btn btn-success mx-2" onclick="voir01()" id="voirplus">VOIR PLUS</button>
        </div>
    </div>




    {{-- more --}}
    <style>
        #more01 {
            display: none;
        }
        #more02 {
            display: none;
        }
    </style>
    <div id="more01">
    <div class="row pt-4 border rounded p-4" style="background-color: whitesmoke;">
        <div class="col-sm-3" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 class="mx-4" style="text-align: left;"><b>Transits</b></h4>
                <hr>
            </div>
            <div class="pt-4">
                @if ($typecourrier == "colis" || $typecourrier == "lettreRapida" || $typecourrier == "autreObjet" || $typecourrier == "colis")
                <h5 class="mx-4">CTPR</h5>
                @endif

                @if ($typecourrier == "lettreOrdinaire" || $typecourrier == "lettreRecommande" || $typecourrier == "sps")
                <h5 class="mx-4">CENTRI</h5>
                @endif
                     <h5 class="mx-4">{{$acheminement->transit->lieutransit1}}</h5>

                 @if ($acheminement->transit->lieutransit2 > 0 || $acheminement->transit->lieutransit3 > 0 || $acheminement->transit->lieutransit4 > 0)
                     <h5 class="mx-4">{{$acheminement->transit->lieutransit2}}</h5>
                     <h5 class="mx-4">{{$acheminement->transit->lieutransit3}}</h5>
                 </div>
                     <h5 class="mx-4">{{$acheminement->transit->lieutransit4}}</h5>  
                 @endif
            </div>
        </div>
        
        <div class="col-sm-6" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 class="mx-4" style="text-align: center;"><b>Moyen de transport</b></h4>
                <hr>
                
            </div>
            <div class="pt-4">   
                @if ($acheminement->transit->lieutransit1 == 0)
                <h5 class="mx-4"><i class="bi bi-forward-fill"></i> {{$acheminement->transit->moyendep}}</h5>
                @endif
                @if ($acheminement->transit->lieutransit1 > 0)
                <div class="d-grid">
                    <h5 class="mx-4" style="text-align: center">{{$acheminement->trajet->agencedepot->lieu}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit1}} : <b>{{$acheminement->transit->moyendep}}</b></h5>
                </div>

                @if ($acheminement->transit->lieutransit2 == 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}} : <b>{{$acheminement->transit->moyen1}}</b></h5>
                </div>
                @endif
                @endif
                @if ($acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit2}} : <b>{{$acheminement->transit->moyen1}}</b></h5>
                </div>

                @if ($acheminement->transit->lieutransit3 == 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}} : <b>{{$acheminement->transit->moyen2}}</b></h5>
                </div>
                @endif

                @endif
                @if ($acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0 && $acheminement->transit->lieutransit3 > 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit3}} : <b>{{$acheminement->transit->moyen2}}</b></h5>
                </div>


                @if ($acheminement->transit->lieutransit4 == 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit3}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}} : <b>{{$acheminement->transit->moyen3}}</b></h5>
                </div>
                @endif

                @endif

                @if ( $acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0 && $acheminement->transit->lieutransit3 > 0 && $acheminement->transit->lieutransit4 > 0)
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit3}}<i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit4}} : <b>{{$acheminement->transit->moyen3}}</b></h5>
                </div>
                
                <div class="d-grid pt-3">
                    <h5 class="mx-4" style="text-align: center;">{{$acheminement->transit->lieutransit4}}<i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}} : <b>{{$acheminement->transit->moyen4}}</b></h5>
                </div>
                @endif
            </div>
        </div>

        <div class="col-sm-3">
            <div style="background-color: whitesmoke;">
                <h4 class="mx-4" style="text-align: right;"><b>Parcours</b></h4>
                <hr>
                
            </div>
            <div class="pt-4">
                @foreach ($parcours as $parcour)
                <input type="hidden" id="lieuparcours" value="{{$parcour->trajet}}">
                    @php
                    $parcourstraj = json_decode($parcour->trajet)
                    @endphp
                    @foreach ($parcourstraj as $partaj)
                    <h5 class="mx-4" style="text-align: right;"> {{$partaj}}</h5>  
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
    <hr>
    <div class="row pt-4 border rounded" style="background-color: whitesmoke;">
        <div class="d-flex justify-content-center">
                <div class="col-sm-4">
                    <div class=" mb-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white;">Fréquence (dépôt)</h4>
                        
                    </div>
                    <div class="pt-2" style="border-radius: 6px;">
                        <h5 style="text-align: center;">Départ : {{$acheminement->trajet->agencedepot->lieu}}</h5>
                        <h5 style="text-align: center; ">
                             
                                    @if ($acheminement->trajet->agencedepot->frequence == 0)
                                    <b>Tous les jours</b>
                                    @endif
                                    @if ($acheminement->trajet->agencedepot->frequence == 1)
                                    <b>Lundi</b> 
                                    @endif
                                    @if ($acheminement->trajet->agencedepot->frequence == 2)
                                    <b>Mardi</b> 
                                    @endif
                                    @if ($acheminement->trajet->agencedepot->frequence == 3)
                                    <b>Mercredi</b> 
                                    @endif
                                    @if ($acheminement->trajet->agencedepot->frequence == 4)
                                    <b>Jeudi</b> 
                                    @endif
                                    @if ($acheminement->trajet->agencedepot->frequence == 5)
                                    <b>Vendredi</b> 
                                    @endif  
                        </h5>

                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="mb-2 mx-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white; ">Distance</h4>
                    </div>
                    <div class="pt-2 mx-2 p-3" style=" border-radius: 6px;">
                        <h5 style="text-align: center; ">{{$acheminement->trajet->agencedepot->lieu}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</h5>
                        <h5 style="text-align: center; "><b>{{$acheminement->trajet->distance}} km</b></h5>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="mb-2 mx-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white; ">Durée de voyage</h4>
                    </div>
                    <div class="pt-2 mx-2 p-3" style=" border-radius: 6px;">
                        <h5 style="text-align: center; ">{{$acheminement->trajet->agencedepot->lieu}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</h5>
                        <h5 style="text-align: center; ">
                            <b>
                                {{$acheminement->trajet->temptrajet}} 
                                @if ($acheminement->trajet->temptrajet > 1)
                                jours
                                @else
                                jour
                                @endif 
                            </b>
                        </h5>
                    </div>
                </div>
        </div>
    </div>
    <div class="row pt-4 d-flex justify-content-center p-4">
        <div class="col-sm-6 d-flex justify-content-center">
            <button class="btn btn-success mx-2" onclick="voir02()" id="voirplus02">VOIR SUR MAP</button>
        </div>
    </div>

    <script>
            var map = L.map('map').setView([-18.933333, 47.516667], 7);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: ' PAOSITRA MALAGASY'
}).addTo(map);


var icones = L.icon({
    iconUrl: "img/logo.png",
    iconSize: [40, 40],
    iconAnchor: [10, 29],
    popupAnchor: [0, -29]
  });


  var latitude = document.getElementById('lat').value;
  var longitude = document.getElementById('long').value;
  var agcontact = document.getElementById('contact').value;
  var aglieux = document.getElementById('lieux').value;

  var lat_tableau = latitude.split(','); 
  var long_tableau = longitude.split(','); 
  var agcontact_tableau = agcontact.split(','); 
  var agencelieux_tableau = aglieux.split(',');


  for (var i = 0; i < lat_tableau.length; i++) {
    var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map).bindPopup("<b> Agence : </b>" + agencelieux_tableau[i] + "<br> <b> Contact : </b>" + agcontact_tableau[i] + " <br> <b> Horaire : </b> 08h à 16h");
  }    

  var latstart = document.getElementById("latstart").value;
  var longstart = document.getElementById("longstart").value;

  var latend = document.getElementById("latend").value;
  var longend = document.getElementById("longend").value;



  L.Routing.control({
    waypoints: [
    L.latLng(latstart, longstart),
    L.latLng(latend, longend)
    ],

    // router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
    router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
    profile: 'car',
    // enableHighAccuracy: true,
    // maxAge: 0,
    // timeout: 5000,
    // polylinePrecision: 6,
    // waypointMode: 'snap',
    // show: false,
    // timeout: 5000,
    showAlternatives: true,
    // router: new L.Routing.GraphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
    
    lineOptions: {
      styles: [{color: 'blue', opacity: 0.7, weight: 4}]
   },
    language : 'fr',
    routeWhileDragging: true,
    autoRoute: true,
    // collapsible: true,
    createMarker: function() { return null; },
    // draggableWaypoints: false,
    addWaypoints: false

}).addTo(map);

// L.marker([50.5, 30.5]).addTo(map)
    </script>
    <div class="row pt-4" style="border-radius: 7px;" id="more">
        <h4 style="text-align: center; font-family: Poppins;">Carte avec itinéraire du trajet : {{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}}) <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedestination->dirpm}})</h4>
        <div class="col-sm-6 m-2 pt-4" id="map"></div>
    </div>
    </div>
    {{-- more --}}

    @endforeach
@endsection