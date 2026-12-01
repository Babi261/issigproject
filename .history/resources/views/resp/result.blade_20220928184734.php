@extends('layouts.resp')

@section('content')

@foreach ($acheminements as $acheminement)
        <div class="pt-1 m-3">
            <h4>Voir plan d'acheminement</h4>
            <div class="row pt-4">
                <div class="col-sm-4"> <h5>Date de dépot :</h5>  <label for="" style="text-transform: capitalize;">{{$datedep}}</label></div>
                <div class="col-sm-4">
                   <h5>Agence de dépot :</h5>    <label for="">{{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
                <div class="col-sm-4">
                    <h5>Agence de déstination :</h5>    <label for="">{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
            </div>

            <div class="row pt-5">
                <div class="col-sm-4"> <h5>Type courrier :</h5>  <label for="" style="text-transform: capitalize;">{{$acheminement->type_courrier}}</label></div>
                <div class="col-sm-4">

                   <h5>Transit :</h5>

                   <div class="d-flex pt-2">
                    {{-- <label><b>Départ : </b></label> --}}
                    <b><label for="" class="mx-2">{{$acheminement->trajet->agencedepot->lieu}} - {{$acheminement->trajet->agencedepot->dirpm}}</label></b>
                   </div><br>
                  

                   @if ($typecourrier == "colis" || $typecourrier == "lettreRapida" || $typecourrier == "autreObjet" || $typecourrier == "colis")
                   <label for="">CTPR</label>
                   @endif

                   @if ($typecourrier == "lettreOrdinaire" || $typecourrier == "lettreRecommande" || $typecourrier == "sps")
                   <label for="" class="mx-2">CENTRI</label>
                   @endif
            
                    {{-- @if ($acheminement->type_courrier == "colis") --}}
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis") --}}
                    
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @endif --}}




                    <div class="d-flex">
                        {{-- <label for="">{{$acheminement->transit->lieutransit1}}</label>  --}}
                        {{-- <label for="" class="mx-2"><strong>{{$acheminement->transit->moyendep}}</strong></label> --}}
                    </div>

                    <div class="d-flex">
                        <label for="" class="mx-2">{{$acheminement->transit->lieutransit1}} </label>
                        <label for="" class="mx-2">{{$acheminement->transit->lieutransit2}}</label> 
                        {{-- <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen1}}</strong></label> --}}
                    </div>

                    <div class="d-flex">
                        <label for="" class="mx-2">{{$acheminement->transit->lieutransit2}} </label>
                        {{-- -<label for="">{{$acheminement->transit->lieutransit3}}</label>  --}}
                        {{-- <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen2}}</strong></label> --}}
                    </div>

                    <div class="d-flex">
                        <label for="" class="mx-2">{{$acheminement->transit->lieutransit3}} </label>
                        {{-- -<label for="">{{$acheminement->transit->lieutransit4}}</label>  --}}
                        {{-- <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen3}}</strong></label> --}}
                    </div>
                    <div class="d-flex">
                        <label for="" class="mx-2">{{$acheminement->transit->lieutransit4}} </label>
                        <label for="" class="mx-2">{{$acheminement->trajet->agencedestination->lieu}}</label> 
                    </div> <br>

                    <div class="d-flex">
                         {{-- <b>Déstination :</b> --}}
                         <b><label for="">{{$acheminement->trajet->agencedestination->lieu}} - {{$acheminement->trajet->agencedestination->dirpm}}</label></b>
                    </div>
                    



                
                </div>
                <div class="col-sm-4">
                    <h5>Parcours :</h5>
                    
                        @foreach ($parcours as $parcour)
                        <ul>
                            <li><label for="">{{$parcour->trajet}}</label></li>
                        </ul> 
                        @endforeach
                    
                </div>
            </div>
            <hr>
            <div class="row pt-2">

                <div class="col-sm-3"> <h5>Date de départ :</h5>  <h5 style="text-transform: capitalize;">{{$datedepart}}</h5></div>
                <div class="col-sm-3"><h5>Durée de voyage</h5> 
                    <h5>{{$acheminement->trajet->temptrajet}} 
                        @if ($acheminement->trajet->temptrajet > 1)
                        jours
                        @else
                        jour
                        @endif 
                    </h5>
                </div>
                <div class="col-sm-3"></div> 
                <div class="col-sm-3">
                    <h5>Date de livraison :</h5> <h4 style="background-color: #157347; color: white; text-align: center;">Le {{$datelivs}}</h4>   
                </div>

            </div>
        </div>
    @endforeach




    
@endsection