@extends('layouts.resp')

@section('content')

@foreach ($acheminements as $acheminement)

        <style>
    .list-group {
        font-family: Roboto;
        font-size: 17px;
        height: 175px;
        overflow-y: scroll;
    }

    label {
        font-size: 17px;
        margin-left: 2px;
    }

    /* #titre {
        font-family: Montserrat;
    } */
    h5 {
        font-family: Roboto;
        color: #212427;
    }
        </style>




        <div class="pt-1 m-3">
            <h4 style="color: #004387; text-align: center;" id="titre">PLAN D'ACHEMINEMENT</h4>
            <hr>



            <div class="row pt-3">
                <div class="col-sm-3">
                    <h5><b>Date de dépot </b></h5>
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
                        Tous les Lundi
                        @endif
                        @if ($acheminement->trajet->agencedepot->frequence == 2)
                        Tous les Mardi
                        @endif
                        @if ($acheminement->trajet->agencedepot->frequence == 3)
                        Tous les Mercredi
                        @endif
                        @if ($acheminement->trajet->agencedepot->frequence == 4)
                        Tous les Jeudi
                        @endif
                        @if ($acheminement->trajet->agencedepot->frequence == 5)
                        Tous les Vendredi
                        @endif
                    </label>
                </div>

                <div class="col-sm-3 d-grid">
                    <h5><b>Agence de déstination </b></h5>    <label for="">{{$acheminement->trajet->agencedestination->lieu}}  - {{$acheminement->trajet->agencedestination->dirpm}}</label>
                    <label>Tél : {{$acheminement->trajet->agencedestination->contact}}</label>
                </div>

            </div>
            <hr>
            <div class="row pt-2">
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
                <div class="col-sm-3">
                    <h5><b>Moyen </b></h5>
                    <div class="d-grid">
                        <label>{{$acheminement->trajet->agencedepot->lieu}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit1}}</label>
                        <label>{{$acheminement->transit->moyendep}}</label>
                    </div>


                @if ($acheminement->transit->lieutransit2 > 0 || $acheminement->transit->lieutransit3 > 0 || $acheminement->transit->lieutransit4 > 0)
                    <div class="d-grid pt-3">
                        <label>{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit2}}</label>
                        <label for="">{{$acheminement->transit->moyen1}}</label>
                    </div>
                    <div class="d-grid pt-3">
                        <label>{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit3}}</label>
                        <label for="">{{$acheminement->transit->moyen2}}</label>
                    </div>
                    <div class="d-grid pt-3">
                        <label>{{$acheminement->transit->lieutransit2}} <i class="bi bi-arrow-right"></i> {{$acheminement->transit->lieutransit3}}</label>
                        <label for="">{{$acheminement->transit->moyen3}}</label>
                    </div>
                @endif

                    <div class="d-grid pt-3">
                        <label>{{$acheminement->transit->lieutransit1}} <i class="bi bi-arrow-right"></i> {{$acheminement->trajet->agencedestination->lieu}}</label>
                        <label for="">{{$acheminement->transit->moyen1}}</label>
                    </div>


                </div>

                <div class="col-sm-3">
                   <h5><b>Transit </b></h5>
                   {{-- <div class="d-flex"> --}}
                   {{-- <label for="">{{$acheminement->trajet->agencedepot->lieu}}</label> --}}
                   {{-- </div> --}}
                   {{-- <label for="">Moyen de transport : {{$acheminement->transit->moyen}}</tr></label> --}}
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

                    <div class="d-flex pt-2">
                         {{-- <label for="">{{$acheminement->trajet->agencedestination->lieu}}</label> --}}
                    </div>
                </div>

                <div class="col-sm-3">
                    <h5><b>Parcours </b></h5>
                    <ul class="list-group">
                        @foreach ($parcours as $parcour)
                            <li class="list-group-item">{{$parcour->trajet}}</li> 
                        @endforeach
                    </ul> 
                    
                </div>
            </div>
            <hr>
            <div class="row pt-2">
                <div class="col-sm-3"> <h5><i class="bi bi-calendar-minus"></i><b class="mx-2">Date de départ </b></h5> <label  style="text-transform: capitalize;"> <mark style="background-color: #124f8d; color: white; font-size: 20px; border-radius: 4px; font-family: Roboto;">{{$datedepart}}</mark></label></div>
                <div class="col-sm-3">
                    <h5><i class="bi bi-arrow-right"></i><b class="mx-2">Distance</b></h5>
                    <label for="">{{$acheminement->trajet->distance}}</label> km
                </div> 
                <div class="col-sm-3">
                    <h5><i class="bi bi-clock-history"></i><b class="mx-2">Durée de voyage</b></h5> 
                    <label>{{$acheminement->trajet->temptrajet}} 
                        @if ($acheminement->trajet->temptrajet > 1)
                        jours
                        @else
                        jour
                        @endif 
                    </label>
                </div>
                <div class="col-sm-3">
                    <h5><i class="bi bi-calendar-check"></i><b class="mx-2">Date de livraison </b></h5> <label style="font-size: 15px; text-transform: capitalize;"><mark style="background-color: #7bae37; color: white; font-size: 20px; border-radius: 4px; font-family: Roboto;">{{$datelivs}}</mark></label>
                </div>
            </div>
            <div class="row pt-4">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <div class="d-grid gap-2 d-md-block">
                    <button class="btn btn-primary">voir map</button>
                    </div>
                </div>
                <div class="col-sm-4"></div>

                
            </div>
            
        </div>
        <hr>
    @endforeach




    
@endsection