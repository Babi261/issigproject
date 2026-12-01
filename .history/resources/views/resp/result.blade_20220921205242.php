@extends('layouts.resp')

@section('content')
    {{-- @foreach ($acheminements['acheminements'] as $acheminement)
    date de dépot : <h1>{{date('d-m-Y', strtotime($acheminement->date_de_depot))}}</h1>
    agenced de dépot :  <h1>{{$acheminement->trajet->agencedep->lieu}} ({{$acheminement->trajet->agencedep->dirpm}})</h1>
    agenced de déstination :  <h1>{{$acheminement->trajet->agencedes->lieu}} ({{$acheminement->trajet->agencedes->dirpm}})</h1>
    transit :  <h1>CTPR - {{$acheminement->transit->lieutransit1}}</h1>
    @endforeach --}}

    @foreach ($acheminements as $ach)
    date de dépot : <h1>{{date('d-m-Y', strtotime($ach->date_de_depot))}}</h1>
    agenced de dépot :  <h1>{{$ach->trajet->agencedep->lieu}} ({{$ach->trajet->agencedep->dirpm}})</h1>
    agenced de déstination :  <h1>{{$ach->trajet->agencedes->lieu}} ({{$ach->trajet->agencedes->dirpm}})</h1>
    transit :  <h1>CTPR - {{$ach->transit->lieutransit1}}</h1>
    <h5>{{$ach->parcour->trajet}}</h5>
    @endforeach
            @foreach ($ach->parcour as $par)
                
            @endforeach
    {{-- parcours : 
    @foreach ($parcours as $par)
        <h5>{{$par->trajet}}</h5>
    @endforeach --}}
    {{-- @foreach ($acheminements['parcours'] as $acheminement) --}}
    {{-- @foreach ($acheminement->parcour as  $y) --}}
     {{-- <h5>{{ $acheminement->trajet}}</h5>  --}}
    {{-- @if ($y->id == $acheminement->parcour->id)
    
    @endif --}}
    {{-- @endforeach --}}
        {{-- <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1> --}}
@endsection