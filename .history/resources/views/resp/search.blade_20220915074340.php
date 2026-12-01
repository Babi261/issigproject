@extends('layouts.resp')

@section('content')
    <div class="container pt-4" >
        @foreach ($env as $envoi)
        Réf : <h4 style="color: black;">{{$envoi->reference}}</h4>
        type : <h4 style="color: black;">{{$envoi->courrier->type}}</h4>
        Nom exp : <h4 style="color: black;">{{$envoi->clientexp->nom}}</h4>
        Nom des : <h4 style="color: black;">{{$envoi->clientdes->nom}}</h4>
        Agence de dépot : <h4 style="color: black;">{{$envoi->agencedep->lieu}}</h4>
        @foreach ($histenvs as $histenv)
        Moyen de transport : <h4 style="color: black;>{{ $histenvs->moyen}}</h4>   
        @endforeach
        transit : <h4 style="color: black;">{{$envoi->transit->tlieu}}</h4>
        Agence de destination : <h4 style="color: black;">{{$envoi->agencedes->lieu}}</h4>
        Statut : <h4 style="color: black;">
            @if ($envoi->status == 1)
                <span>validé</span>

            @else 

            @endif
            </h4>
        Date de dep : <h4 style="color: black;">{{$envoi->created_at}}</h4>
        <hr>
        @endforeach
    </div>
    @endsection

