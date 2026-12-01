@extends('layouts.resp')

@section('content')
    @foreach ($acheminements as $acheminement)
        trajet : dépot :  <h1>{{$acheminement->trajet->agencedep->lieu}} - {{$acheminement->trajet->agencedep->dirpm}}</h1>
        trajet : déstination :  <h1>{{$acheminement->trajet->agencedes->lieu}} - {{$acheminement->trajet->agencedep->lieu->dirpm}}</h1>

        {{-- <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1>
        <h1>{{$acheminement->}}</h1> --}}
    @endforeach
@endsection