@extends('layouts.resp')

@section('content')
    <div class="container pt-4">
        @foreach ($envois as $envoi)
        Réf : <h4>{{$envoi->reference}}</h4>
        type : <h4>{{$envoi->courrier->type}}</h4>
        Nom exp : <h4>{{$envoi->clientexp->nom}}</h4>
        Nom des : <h4>{{$envoi->clientdes->nom}}</h4>
        Agence de dép : <h4>{{$envoi->agencedep->lieu}}</h4>
        Agence de des : <h4>{{$envoi->agencedes->lieu}}</h4>
        transit : <h4>{{$envoi->transit->tlieu}}</h4>
        Statut : <h4>{{$envoi->Statut}}</h4>
        Date de dep : <h4>{{$envoi->created_at}}</h4>
        <hr>
        @endforeach
    </div>
    @endsection

