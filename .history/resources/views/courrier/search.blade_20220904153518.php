@extends('layouts.base')

@section('content')
    <div class="container">
        @foreach ($envois as $envoi)
        Réf : <h1>{{$envoi->reference}}</h1>
        type : <h1>{{$envoi->courrier->type}}</h1>
        Nom exp : <h1>{{$envoi->clientexp->nom}}</h1>
        Nom des : <h1>{{$envoi->clientdes->nom}}</h1>
        Agence de dép : <h1>{{$envoi->agencedep->lieu}}</h1>
        Agence de des : <h1>{{$envoi->agencedes->lieu}}</h1>
        Statut : <h1>{{$envoi->Statut}}</h1>
        Date de dep : <h1>{{$envoi->created_at}}</h1>
        <hr>
        @endforeach
    </div>


    @endsection
<
