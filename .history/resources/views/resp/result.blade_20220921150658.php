@extends('layouts.resp')

@section('content')
    {{-- @foreach ($acheminements['acheminements'] as $acheminement) --}}
    dépot :  <h1>{{$acheminements->trajet->agencedep->lieu}} - {{$acheminements->trajet->agencedep->dirpm}}</h1>
    déstination :  <h1>{{$acheminements->trajet->agencedes->lieu}} - {{$acheminements->trajet->agencedes->dirpm}}</h1>
    transit :  <h1>CTPR - {{$acheminements->transit->lieutransit1}}</h1>
    {{-- @endforeach --}}
    
    @foreach ($acheminements['parcours'] as $acheminement)
    {{-- @foreach ($acheminement->parcour as  $y) --}}
     <h1>{{ $acheminement->trajet}}</h1> 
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