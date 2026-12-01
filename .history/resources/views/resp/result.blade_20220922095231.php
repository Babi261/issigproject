@extends('layouts.resp')

@section('content')

    {{-- @foreach ($acheminements as $ach) --}}
    {{-- date de dépot : <h1>{{date('d-m-Y', strtotime($ach->date_de_depot))}}</h1> --}}
    agence de dépot :  <h1>{{$acheminements[0]->trajet[0]->agencedep[0]->lieu}}</h1>
    {{-- agenced de déstination :  <h1>{{$ach->trajet->agencedes->lieu}} ({{$ach->trajet->agencedes->dirpm}})</h1> --}}
    {{-- transit :  <h1>CTPR - {{$ach->transit->lieutransit1}}</h1> --}}
    {{-- @endforeach --}}

    parcours : 
    @foreach ($parcours as $par)
        <h5>{{$par->trajet}}</h5>
    @endforeach
@endsection