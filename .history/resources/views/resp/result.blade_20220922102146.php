@extends('layouts.resp')

@section('content')

    @foreach ($acheminements as $acheminement)
    date de dépot : <h1>{{date('d-m-Y', strtotime($acheminement->date_de_depot))}}</h1>
    agence de dépot :  <h1>{{$acheminement->trajet->agencedepot->lieu}} ({{$acheminement->trajet->agencedepot->dirpm}})</h1>
    agenced de déstination :  <h1>{{$acheminement->trajet->agencedestination->lieu}} ({{$acheminement->trajet->agencedestination->dirpm}})</h1>
    transit :  <h1>CTPR - {{$acheminement->transit->lieutransit1}}</h1>
    @endforeach

    parcours : 
    @foreach ($parcours as $parcour)
        <h5>{{$parcour->trajet}}</h5>
    @endforeach
@endsection