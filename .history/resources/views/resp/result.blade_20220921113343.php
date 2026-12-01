@extends('layouts.resp')

@section('content')
    @foreach ($acheminements as $acheminement)
        trajet : dépot :  <h1>{{$acheminement->trajet->id_agencedep}}</h1>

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