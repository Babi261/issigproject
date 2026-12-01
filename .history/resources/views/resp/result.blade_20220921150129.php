@extends('layouts.resp')

@section('content')
    @foreach ($acheminements['acheminements'] as $acheminement)
    @foreach ($acheminements['parcours'] as $ach)
        @if ($acheminement->parcour_id == $ach->id) 
            @foreach ($ach->trajet as $trajet)
            <h1>{{$trajet}}</h1>
            @endforeach
        @endif
    @endforeach
    {{-- dépot :  <h1>{{$acheminement->trajet->agencedep->lieu}} - {{$acheminement->trajet->agencedep->dirpm}}</h1>
    déstination :  <h1>{{$acheminement->trajet->agencedes->lieu}} - {{$acheminement->trajet->agencedes->dirpm}}</h1>
    transit :  <h1>CTPR - {{$acheminement->transit->lieutransit1}}</h1> --}}
    @endforeach
    
    
    
    {{-- @foreach ($acheminement->parcour as  $y) --}}
     {{-- <h1>{{ $acheminement->trajet}}</h1>  --}}
    {{-- @if ($y->id == $acheminement->parcour->id)
    
    @endif --}}






        {{-- <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1> --}}
@endsection