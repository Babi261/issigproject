@extends('layouts.resp')

@section('content')
    <div class="container pt-4" >
 
        Réf : <h4 style="color: black;">{{$envois->reference}}</h4>
        type : <h4 style="color: black;">{{$envois->courrier->type}}</h4>
        Nom exp : <h4 style="color: black;">{{$envois->clientexp->nom}}</h4>
        Nom des : <h4 style="color: black;">{{$envois->clientdes->nom}}</h4>
        Agence de dépot : <h4 style="color: black;">{{$envois->agencedep->lieu}}</h4>
        Date de dépot : <h4 style="color: black;">{{date('d-m-Y', strtotime($envois->created_at))}}</h4>
        Moyen de transport : <h4 style="color: black;">{{ $histenvs->moyen}}</h4> 
        Date de départ : <h4 style="color: black;">{{date('d-m-Y', strtotime($histenvs->date_de_depart))}}</h4>  
        transit : <h4 style="color: black;">{{$envois->transit->tlieu}}</h4>
        Agence de destination : <h4 style="color: black;">{{$envois->agencedes->lieu}}</h4>
        Statut : <h4 style="color: black;">
            @if ($envois->status ==0)
               <span style="background-color: orangered;"> en attente</span>
            @else
              <span style="background-color: green;">Validé</span>
            @endif
            </h4>
        <hr>
    </div>
    @endsection

