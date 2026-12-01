@extends('layouts.resp')

@section('content')
<link rel="stylesheet" href="stylelisteatt.css">
<div class="container-fluid pt-5">
  <div class="table-responsive">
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
          <th scope="col">Action</th>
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
          <td>{{$envoi->Statut}}</td>
          <td>{{date('d-m', strtotime($envoi->created_at))}}</td>
          <td>
        <div class="dropdown">
          <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
            Statut<span class="caret"></span></button>
            <ul class="dropdown-menu">
              <li><a href="http://">Valider</a></li>
              <li><a href="http://">en attente</a></li>

            </ul>
        </div>
          </td>
        </tr>


        @endforeach
      </tbody>
  </table>

  </div>
    
</div>

@endsection