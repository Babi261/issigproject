@extends('layouts.resp')

@section('content')
<h3>Voir plan d'acheminement</h3>
@foreach ($acheminements as $acheminement)
        <div class="pt-4">
            <div class="row">
                <div class="col-sm-4"> <h5>Date de dépot :</h5>  <label for="">{{$datedep}}</label></div>
                <div class="col-sm-4">
                   <h5>Agence de dépot :</h5>    <label for="">{{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
                <div class="col-sm-4">
                    <h3>Agence de déstination :</h3>    <label for="">{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
            </div>

            <div class="row pt-4">
                <div class="col-sm-4"> <h5>Type courrier :</h5>  <label for="">{{$acheminement->type_courrier}}</label></div>
                <div class="col-sm-4">
                   <h5>transit :</h5>
                   <label for="">
                    @if ($acheminement->type_courrier == "colis")
                    CTPR -  {{$acheminement->transit->lieutransit1}}
                    @else
                    {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
                    @endif
                   </label>
                </div>
                <div class="col-sm-4">
                    <h3>Agence de déstination :</h3>    <label for="">{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</label>
                </div>
            </div>
        </div>


   
    date de départ : <h3>{{$datedepart}}</h3>
    date de livraison :<h3>{{$datelivs}}</h3>
   
    agenced de déstination :  <h3>{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedestination->dirpm}})</h3>
    transit : 
     <h3>
        @if ($acheminement->type_courrier == "colis")
        CTPR -  {{$acheminement->transit->lieutransit1}}
        @else
        {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
        @endif
    </h3>  
       
    @endforeach

    parcours : 
    @foreach ($parcours as $parcour)
        <h5>{{$parcour->trajet}}</h5>
    @endforeach

    
@endsection