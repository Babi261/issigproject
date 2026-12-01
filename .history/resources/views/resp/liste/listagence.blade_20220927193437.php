@extends('layouts.resp')

@section('content')
<table class="table table-bordered">
    <thead class="thead-dark">
      <tr>
        <th scope="col">Lieu</th>
        <th scope="col">DIRPM</th>
        <th scope="col">Code postal</th>
        <th scope="col">Moyen</th>
        <th scope="col">Contact</th>
        <th scope="col">E-mail</th>
        <th scope="col">Fréquence (départ)</th>

      </tr>
    </thead>
    <tbody>
        @foreach ($envois as $envoi)
      <tr>
        <th scope="row">{{$envoi->reference}}</th>
        <td>{{$envoi->courrier->type}}</td>
        <td>{{$envoi->clientexp->nom}}</td>
        <td>{{$envoi->clientdes->nom}}</td>
        <td>{{$envoi->agencedep->lieu}}</td>
        <td>{{$envoi->agencedes->lieu}}</td>
        <td>{{$envoi->Statut}}</td>
        <td>{{$envoi->created_at}}</td>
        
      </tr>
      @endforeach
    </tbody>
</table>

@endsection