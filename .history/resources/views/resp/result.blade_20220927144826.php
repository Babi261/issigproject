@extends('layouts.resp')

@section('content')

@foreach ($acheminements as $acheminement)
        <div class="pt-1 m-3">
            <h4>Voir plan d'acheminement</h4>
            <div class="row pt-4">
                <div class="col-sm-4"> <h5>Date de dépot :</h5>  <label for="">{{$datedep}}</label></div>
                <div class="col-sm-4">
                   <h5>Agence de dépot :</h5>    <label for="">{{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
                <div class="col-sm-4">
                    <h5>Agence de déstination :</h5>    <label for="">{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
            </div>

            <div class="row pt-4">
                <div class="col-sm-4"> <h5>Type courrier :</h5>  <label for="">{{$acheminement->type_courrier}}</label></div>
                <div class="col-sm-4">
                   <h5>Transit :</h5>

            


                    {{-- @if ($acheminement->type_courrier == "colis") --}}
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis")

                    @elseif ($acheminement->type_courrier == "colis") --}}
                    
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    {{-- @endif --}}

                    <div class="d-flex">
                        <label for="">{{$acheminement->trajet->agencedepot->lieu}} </label>
                        -<label for="">{{$acheminement->transit->lieutransit1}}</label> 
                        <label for="" class="mx-2"><strong>{{$acheminement->transit->moyendep}}</strong></label>
                    </div>

                    <div class="d-flex">
                        <label for="">{{$acheminement->transit->lieutransit1}} </label>
                        -<label for="">{{$acheminement->transit->lieutransit2}}</label> 
                        <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen1}}</strong></label>
                    </div>

                    <div class="d-flex">
                        <label for="">{{$acheminement->transit->lieutransit2}} </label>
                        -<label for="">{{$acheminement->transit->lieutransit3}}</label> 
                        <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen2}}</strong></label>
                    </div>

                    <div class="d-flex">
                        <label for="">{{$acheminement->transit->lieutransit3}} </label>
                        -<label for="">{{$acheminement->transit->lieutransit4}}</label> 
                        <label for="" class="mx-2"><strong>{{$acheminement->transit->moyen3}}</strong></label>
                    </div>
                    <div class="d-flex">
                        <label for="">{{$acheminement->transit->lieutransit4}} </label>
                        -<label for="">{{$acheminement->trajet->agencedestination->lieu}}</label> 
                    </div>
                    

                    
                    <label for="">{{$acheminement->transit->moyen1}}</label>


                    <label for="">{{$acheminement->transit->lieutransit2}}</label>
                    <label for="">{{$acheminement->transit->moyen2}}</label>

                    <label for="">{{$acheminement->transit->lieutransit2}}</label>
                    <label for="">{{$acheminement->transit->lieutransit3}}</label>
                    <label for="">{{$acheminement->transit->moyen3}}</label>

                    <label for="">{{$acheminement->transit->lieutransit3}}</label>
                    <label for="">{{$acheminement->transit->lieutransit4}}</label>
                    <label for="">{{$acheminement->transit->moyen4}}</label>

                    <label for="">{{$acheminement->transit->lieutransit4}}</label>
                    <label for="">{{$acheminement->trajet->agencedestination->lieu}}</label>
                    <label for="">{{$acheminement->transit->moyen5}}</label>

                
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
                <div class="col-sm-3"> <h5>Date de départ :</h5>  <h4>{{$datedepart}}</h4></div>
                <div class="col-sm-3"></div>
                <div class="col-sm-3"></div> 
                <div class="col-sm-3">
                    <h5>Date de livraison :</h5> <h4 style="background-color: #157347; color: white; text-align: center;">{{$datelivs}}</h4>   
                </div>

            </div>
        </div>
    @endforeach




    
@endsection