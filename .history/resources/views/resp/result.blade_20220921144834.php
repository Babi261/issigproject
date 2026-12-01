@extends('layouts.resp')

@section('content')
    {{-- @foreach ($acheminements['acheminements'] as $acheminement) --}}
    {{-- dépot :  <h1>{{$acheminement->trajet->agencedep->lieu}} - {{$acheminement->trajet->agencedep->dirpm}}</h1> --}}
    {{-- déstination :  <h1>{{$acheminement->trajet->agencedes->lieu}} - {{$acheminement->trajet->agencedes->dirpm}}</h1> --}}
    {{-- transit :  <h1>CTPR - {{$acheminement->transit->lieutransit1}}</h1>
    @endforeach --}}
    
    parcour : 
    {{-- @foreach ($acheminements['parcours'] as $acheminement) --}}
    {{-- @foreach ($acheminement->parcour as  $y) --}}
     <h1>{{ $acheminements['parcours']}}</h1> 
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