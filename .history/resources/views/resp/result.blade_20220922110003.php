@extends('layouts.resp')

@section('content')

    {{-- @foreach ($acheminements as $acheminement) --}}
    type courrier : <h3>{{$acheminements->type_courrier}}</h3>
    date de dépot : <h3>{{date('d-m-Y', strtotime($acheminements->date_de_depot))}}</h3>
    date de livraison : <h3></h3>
    agence de dépot :  <h3>{{$acheminements->trajet->agencedepot->lieu}} ({{$acheminements->trajet->agencedepot->dirpm}})</h3>
    agenced de déstination :  <h3>{{$acheminements->trajet->agencedestination->lieu}} ({{$acheminements->trajet->agencedestination->dirpm}})</h3>
    transit : 
     <h3>
        @if ($acheminement->type_courrier == "colis")
        CTPR -  {{$acheminement->transit->lieutransit1}}
        @else
        {{-- CTPR -  {{$acheminement->transit->lieutransit1}} --}}
        @endif
    </h3>  
       
    {{-- @endforeach --}}

    parcours : 
    @foreach ($parcours as $parcour)
        <h5>{{$parcour->trajet}}</h5>
    @endforeach

    
@endsection