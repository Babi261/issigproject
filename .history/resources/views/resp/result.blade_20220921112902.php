@extends('layouts.resp')

@section('content')
    @foreach ($acheminements as $acheminement)
        trajet : <h1>{{$acheminement->trajet->agence->lieu}}</h1>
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