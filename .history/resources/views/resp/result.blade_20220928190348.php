@extends('layouts.resp')

@section('content')

@foreach ($acheminements as $acheminement)
        <div class="pt-1 m-3">
            <h4>Plan d'acheminement : </h4>
            <div class="row pt-4">
                <div class="col-sm-4"> <h5>Date de dépot :</h5>  <label for="" style="text-transform: capitalize;">{{$datedep}}</label></div>
                <div class="col-sm-4">
                   <h5>Agence de dépot :</h5>    <label for="">{{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
                <div class="col-sm-4">
                    <h5>Agence de déstination :</h5>    <label for="">{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedestination->dirpm}})</label>
                </div>
            </div>
            <hr>
            <div class="row pt-2">
                <div class="col-sm-4"> <h5>Type courrier :</h5>  <label for="" style="text-transform: capitalize;">{{$typecourrier}}</label></div>
                <div class="col-sm-4">

                   <h5>Transit :</h5>

                   <div class="d-flex">
                    {{-- <label><b>Départ : </b></label> --}}
                   <label for="">{{$acheminement->trajet->agencedepot->lieu}}</label>
                   </div>
                   @if ($typecourrier == "colis" || $typecourrier == "lettreRapida" || $typecourrier == "autreObjet" || $typecourrier == "colis")
                   <b><label for=""  class=" pt-2">CTPR</label></b>
                   @endif

                   @if ($typecourrier == "lettreOrdinaire" || $typecourrier == "lettreRecommande" || $typecourrier == "sps")
                   <b><label for="" class=" pt-2">CENTRI</label></b>
                   @endif
            
                    {{-- @if ($acheminement->type_courrier == "colis") --}}
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis") --}}
                    
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @endif --}}
                    <div class="d-flex">
                        <b><label for="">{{$acheminement->transit->lieutransit1}}</label></b>

                    </div>

                    @if ($acheminement->transit->lieutransit2 > 0 || $acheminement->transit->lieutransit3 > 0 || $acheminement->transit->lieutransit4 > 0)
                    <div class="d-flex">
                        <b><label for="">{{$acheminement->transit->lieutransit2}}</label></b>
                    </div>
                    <div class="d-flex">
                        <b><label for="">{{$acheminement->transit->lieutransit3}}</label></b>
                    </div>

                    <div class="d-flex">
                        <b><label for="">{{$acheminement->transit->lieutransit4}}</label></b>
                    </div>   
                    @endif
                    <div class="d-flex pt-2">
                         <label for="">{{$acheminement->trajet->agencedestination->lieu}}</label>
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

                <div class="col-sm-3"> <h5>Date de départ :</h5>  <label style="text-transform: capitalize;">{{$datedepart}}</label></div>
                <div class="col-sm-3"><h5>Durée de voyage</h5> 
                    <label for="">{{$acheminement->trajet->temptrajet}} 
                        @if ($acheminement->trajet->temptrajet > 1)
                        jours
                        @else
                        jour
                        @endif 
                    </label>
                </div>
                <div class="col-sm-3"></div> 
                <div class="col-sm-3">
                    <h5>Date de livraison :</h5> <b></b><label style="background-color: #157347; color: white; text-align: center;">Le {{$datelivs}}</label></b>
                </div>

            </div>
        </div>
    @endforeach




    
@endsection