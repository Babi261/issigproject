<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="icon" href="img/logo.png" type="image/icon type">
  
      <!-- Custom styles for this template -->
      <link href="css/dashboard.css" rel="stylesheet">
      <link rel="stylesheet" href="css/result.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.css" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">
      <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.Default.css" />
  
    <title>Plan d'acheminement</title>
</head>
<body>
    <div class="container">
        <style>
            html {
            scroll-behavior: smooth;
          }
        </style>
          
        <input type="hidden" id="lat" value="{{$latitude}}">
        <input type="hidden" id="long" value="{{$longitude}}">
        <input type="hidden" id="contact" value="{{$contact}}">
        <input type="hidden" id="lieux" value="{{$lieux}}">
        
        @foreach ($acheminements as $acheminement)
                <div class=" m-2">
                    <form id="form">
                            <div class="row mb-2">
                                <input type="hidden" id="latstart" value="{{$acheminement->trajet->agencedepot->lat}}">
                                <input type="hidden" id="longstart" value="{{$acheminement->trajet->agencedepot->long}}">
                                <input type="hidden" id="latend" value="{{$acheminement->trajet->agencedestination->lat}}">
                                <input type="hidden" id="longend" value="{{$acheminement->trajet->agencedestination->long}}">
                                <div class="col-sm-4"></div>
                                    <div class="col-sm-4">
                                        <h4 style="color: #004387; font-family: Roboto;" id="titre"><b>PLAN D'ACHEMINEMENT</b></h4>
                                    </div>
                                    <div class="col-sm-4">
                                        <a href="#map" class="btn" style="float: right; background-color: #004387; color: white;"><i class="bi bi-map" ></i> Voir map</a>
                                    </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">
                                    <a href="#map" class="btn" style="float: right; background-color: #004387; color: white;"><i class="bi bi-map" ></i> Voir map</a>
                                </div>
                            </div>
                    
                    
        
                    <div class="row pt-3 border p-3 rounded">
                        <div class="col-sm-3">
                            <h5><b>Date de dépot</b></h5>
                            
                            <label for="" style="text-transform: capitalize;">{{$datedep}}</label>
                        </div>
        
                        <div class="col-sm-3 d-grid">
                           <h5><b>Agence de dépot </b></h5>
                           <label for="">{{$acheminement->trajet->agencedepot->lieu}} - {{$acheminement->trajet->agencedepot->dirpm}}</label>
                           <label>Tél : {{$acheminement->trajet->agencedepot->contact}}</label>
                        </div>
        
                        <div class="col-sm-3">
                            <h5><b>Fréquence </b></h5>
                            <label>Départ : 
                                @if ($acheminement->trajet->agencedepot->frequence == 0)
                                Tous les jours
                                @endif
                                @if ($acheminement->trajet->agencedepot->frequence == 1)
                                Lundi
                                @endif
                                @if ($acheminement->trajet->agencedepot->frequence == 2)
                                Mardi
                                @endif
                                @if ($acheminement->trajet->agencedepot->frequence == 3)
                                Mercredi
                                @endif
                                @if ($acheminement->trajet->agencedepot->frequence == 4)
                                Jeudi
                                @endif
                                @if ($acheminement->trajet->agencedepot->frequence == 5)
                                Vendredi
                                @endif
                            </label>
                        </div>
        
                        <div class="col-sm-3 d-grid">
                            <h5><b>Agence de déstination </b></h5>    <label for="">{{$acheminement->trajet->agencedestination->lieu}}  - {{$acheminement->trajet->agencedestination->dirpm}}</label>
                            <label>Tél : {{$acheminement->trajet->agencedestination->contact}}</label>
                        </div>
        
                    </div>
                    <hr style="height: 2px;">
                    <div class="row pt-2 border p-3 rounded">
                        <div class="col-sm-3">
                            <h5><b>Type courrier </b></h5>
                            @if ($typecourrier == 'lettreRapida')
                            <label for="" style="text-transform: capitalize;">Lettre Rapida</label>
                            @endif
                            @if ($typecourrier == 'colis')
                            <label for="" style="text-transform: capitalize;">Colis</label>
                            @endif
                            @if ($typecourrier == 'lettreOrdinaire')
                            <label for="" style="text-transform: capitalize;">Lettre Ordinaire</label>
                            @endif
                            @if ($typecourrier == 'lettreRecommande')
                            <label for="" style="text-transform: capitalize;">Lettre Recommandé</label>
                            @endif
                            @if ($typecourrier == 'autreObjet')
                            <label for="" style="text-transform: capitalize;">Autre Objet</label>
                            @endif
                            @if ($typecourrier == 'sps')
                            <label for="" style="text-transform: capitalize;">SPS</label>
                            @endif
                        </div>
                        <div class="col-sm-3" style="line-height: normal;">
                            <h5><b>Moyen </b></h5>
        
                            @if ($acheminement->transit->lieutransit1 > 0)
                            <div class="d-grid">
                                <label>{{$acheminement->trajet->agencedepot->lieu}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit1}}</label>
                                <label><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyendep}}</label>
                            </div>
        
                            @if ($acheminement->transit->lieutransit2 == 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen1}}</label>
                            </div>
                            @endif
        
                            @endif
        
                            @if ($acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit2}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen1}}</label>
                            </div>
        
                            @if ($acheminement->transit->lieutransit3 == 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen2}}</label>
                            </div>
                            @endif
        
                            @endif
        
                            @if ($acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0 && $acheminement->transit->lieutransit3 > 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit3}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen2}}</label>
                            </div>
        
        
                            @if ($acheminement->transit->lieutransit4 == 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit3}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen3}}</label>
                            </div>
                            @endif
        
                            @endif
        
                            @if ( $acheminement->transit->lieutransit1 > 0 && $acheminement->transit->lieutransit2 > 0 && $acheminement->transit->lieutransit3 > 0 && $acheminement->transit->lieutransit4 > 0)
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit3}}<i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit4}}</label>
                                <label for=""><i class="bi bi-caret-right"></i> {{$acheminement->transit->moyen3}}</label>
                            </div>
                            
                            <div class="d-grid pt-3">
                                <label>{{$acheminement->transit->lieutransit4}}<i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</label>
                                <label for=""><i class="bi bi-caret-right"></i>{{$acheminement->transit->moyen4}}</label>
                            </div>
                            @endif
        
        
                        </div>
        
                        <div class="col-sm-3">
                           <h5><b>Transit </b></h5>
                           @if ($typecourrier == "colis" || $typecourrier == "lettreRapida" || $typecourrier == "autreObjet" || $typecourrier == "colis")
                           <label for=""  class="">CTPR</label>
                           @endif
        
                           @if ($typecourrier == "lettreOrdinaire" || $typecourrier == "lettreRecommande" || $typecourrier == "sps")
                           <label for="" class="">CENTRI</label>
                           @endif
                    
                            <div class="d-flex">
                                <label for="">{{$acheminement->transit->lieutransit1}}</label>
                            </div>
                            @if ($acheminement->transit->lieutransit2 > 0 || $acheminement->transit->lieutransit3 > 0 || $acheminement->transit->lieutransit4 > 0)
                            <div class="d-flex">
                                <label for="">{{$acheminement->transit->lieutransit2}}</label>
                            </div>
                            <div class="d-flex">
                                <label for="">{{$acheminement->transit->lieutransit3}}</label>
                            </div>
                            <div class="d-flex">
                                <label for="">{{$acheminement->transit->lieutransit4}}</label>
                            </div>   
                            @endif
                        </div>
        
                        <div class="col-sm-3">
                            <h5><b>Parcours</b></h5>
        
                            <ul class="" style="padding-left: 1.2rem; list-style: square;">
                                {{-- <ul class="list-group scrollbar scrollbar-primary"> --}}
                                
                                @foreach ($parcours as $parcour)
                                <input type="hidden" id="lieuparcours" value="{{$parcour->trajet}}">
                                    @php
                                    $parcourstraj = json_decode($parcour->trajet)
                                    @endphp
                                    @foreach ($parcourstraj as $partaj)
                                    <li class="" style="font-size: 17px;"> {{$partaj}}</li>  
                                    {{-- <li class="list-group-item">{{$partaj}}</li>  --}}
                                    @endforeach
                                @endforeach
                            </ul> 
                            
                        </div>
                    </div>
                    <hr style="height: 2px;">
                    <div class="row pt-2 border p-3 rounded">
                        <div class="col-sm-3">
                            <h5><i class="bi bi-calendar-minus"></i><b class="mx-2">Date de départ </b></h5>
                            
                            <label  style="text-transform: capitalize;"> {{$datedepart}}</label></div>
                        <div class="col-sm-3">
                            <h5><i class="bi bi-arrow-right"></i><b class="mx-2">Distance</b></h5>
                            
                            <label for="">{{$acheminement->trajet->distance}}</label> <label>km</label>
                        </div> 
                        <div class="col-sm-3">
                            <h5><i class="bi bi-clock-history"></i><b class="mx-2">Durée de voyage</b></h5> 
                            
                            <label>{{$acheminement->trajet->temptrajet}} 
                                @if ($acheminement->trajet->temptrajet > 1)
                                <label>jours</label>
                                @else
                                <label>jour</label>
                                @endif 
                            </label>
                        </div>
                        <div class="col-sm-3">
                            <h5><i class="bi bi-calendar-check"></i><b class="mx-2">Date de livraison </b></h5>
                            
                            
                            <label style="font-size: 15px; text-transform: capitalize;"><mark style="background-color: #7bae37; color: white; font-size: 20px; border-radius: 4px; font-family: Roboto;">{{$datelivs}}</mark></label>
                        </div>
                    </div>
        
                    <div class="row pt-4">
        
                        <div class="col-sm-4">
                            {{-- <a href="#map">midina</a> --}}
                            
                            {{-- <button type="button" class="btn btn-success" style="color: white; margin-right: 10px;" id="scrolldown"><i class="bi bi-filetype-pdf"></i> Version PDF</button> --}}
                            <button type="submit" class="btn" style="background-color: #004387; color: white; float: left;"><i class="bi bi-map" ></i>  Afficher Itinéraire</button>
                        </div>
                        <div class="col-sm-4"></div>
                        <div class="col-sm-4"></div>
                        
                    </form>
                        
                    </div>
                    <div class="row pt-3" style="border-radius: 7px;">
                        <div class="col-sm-6" id="map"></div>
                    </div>
                </div>
        
            @endforeach
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/leaflet.js"></script>
    <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-map.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
    <script src="https://www.mapquestapi.com/sdk/leaflet/v2.2/mq-routing.js?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C"></script>
    <script src="js/mapleaf.js"></script> 
</body>
</html>