@extends('layouts.resp')

@section('content')
    @foreach ($acheminements['acheminements'] as $acheminement)
    agenced de dépot :  <h1>{{$acheminement->trajet->agencedep->lieu}} - {{$acheminement->trajet->agencedep->dirpm}}</h1>
    date de dépot : <h1>{{date('d-m-Y', strtotime($acheminement->date_de_depot))}}</h1>
    
    agenced de déstination :  <h1>{{$acheminement->trajet->agencedes->lieu}} - {{$acheminement->trajet->agencedes->dirpm}}</h1>
    transit :  <h1>CTPR - {{$acheminement->transit->lieutransit1}}</h1>
    @endforeach
    
    parcours : 
    @foreach ($acheminements['parcours'] as $acheminement)
    {{-- @foreach ($acheminement->parcour as  $y) --}}
     <h3>{{ $acheminement->trajet}}</h3> 
    {{-- @if ($y->id == $acheminement->parcour->id)
    
    @endif --}}
    @endforeach
        {{-- <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1> --}}
@endsection