@extends('layouts.resp')

@section('content')

<div class="container-fluid pt-2">
    <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th scope="col">Réference</th>
            <th scope="col">Type</th>
            <th scope="col">Expéditeur</th>
            <th scope="col">Destinataire</th>
            <th scope="col">Agence de dépot</th>
            <th scope="col">Agence de déstination</th>
            <th scope="col">Agence de transit</th>
            <th scope="col">Statut</th>
            <th scope="col">Date de dépot</th>
            {{-- <th scope="col">Action</th> --}}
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
            <td>{{$envoi->transit->tlieu}}</td>
            <td> <a href=""  style="background-color: rgb(5, 68, 5); margin: 10px;">{{$envoi->Statut}}</a></td>
            <td>{{date('d-m-Y', strtotime($envoi->created_at))}}</td>
          </tr>
          @endforeach
        </tbody>
    </table>

</div>

@endsection