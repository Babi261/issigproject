@extends('layouts.resp')

@section('content')
    <div class="container pt-4" >

        @forelse ($env as $envoi)
            
        @empty
            
        @endforelse
        Réf : <h4 style="color: black;">{{$envoi->reference}}</h4>
        type : <h4 style="color: black;">{{$envoi->courrier->type}}</h4>
        Nom exp : <h4 style="color: black;">{{$envoi->clientexp->nom}}</h4>
        Nom des : <h4 style="color: black;">{{$envoi->clientdes->nom}}</h4>
        Agence de dépot : <h4 style="color: black;">{{$envoi->agencedep->lieu}}</h4>
        Date de dep : <h4 style="color: black;">{{$envoi->created_at}}</h4>
        {{-- @foreach ($histenvs as $histenv)
        Moyen de transport : <h4 style="color: black;">{{ $histenv->moyen}}</h4> 
        Date de départ : <h4>{{ $histenv->date_de_depart}}</h4>  
        @endforeach --}}
        transit : <h4> style="color: black;">{{$envoi->transit->tlieu}}</h4>
        Agence de destination : <h4 style="color: black;">{{$envoi->agencedes->lieu}}</h4>
        Statut : <h4 style="color: black;">
            @if ($envoi->status ==0)
               <span style="background-color: orangered;"> en attente</span>
            @else
              <span style="background-color: green;">Validé</span>
            @endif
            </h4>
        <hr>
        @empty
            
        @endforelse

    </div>
    @endsection

