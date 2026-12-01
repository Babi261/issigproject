@extends('layouts.resp')

@section('content')

    @foreach ($acheminements as $ach)
    date de dépot : <h2>{{date('d-m-Y', strtotime($ach->date_de_depot))}}</h2>
    agenced de dépot :  <h2>{{$ach->trajet->agencedep->lieu}} ({{$ach->trajet->agencedep->dirpm}})</h2>
    agenced de déstination :  <h2>{{$ach->trajet->agencedes->lieu}} ({{$ach->trajet->agencedes->dirpm}})</h2>
    transit :  <h2>CTPR - {{$ach->transit->lieutransit1}}</h2>
    @endforeach

    parcours : 
    @foreach ($parcours as $par)
        <h5>{{$par->trajet}}</h5>
    @endforeach

@endsection