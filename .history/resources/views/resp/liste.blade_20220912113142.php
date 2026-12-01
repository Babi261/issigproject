@extends('layouts.resp')

@section('content')

{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous"> --}}
<link rel="stylesheet" href="datacss/datafilter.css">
<div class="table-wrapper">
  <div class="table-title">
    <div class="row">
      <div class="col-sm-6 pt-5"><h2>Liste des envois</h2></div>
      <div class="col-sm-6">
        <div class="btn-group pt-5" data-goggle="buttons">
          <label class="btn btn-info active">
            <input id="radio1" type="radio" name="status" value="all" checked="checked">all
          </label>
          <label class="btn btn-primary">
            <input id="radio1" type="radio" name="status" value="attente">en attente
          </label>
          <label class="btn btn-success">
            <input id="radio1" type="radio" name="status" value="envoye">envoyé
          </label>
        </div>
      </div>
    </div>
  </div>

  <table class="table table-striped table-hover table-responsive">
    <thead style="background-color: whitesmoke">
      <tr>
        <th>Réference</th>
        <th>Type</th>
        <th>Expéditeur</th>
        <th>Destinataire</th>
        <th>Agence de dépot</th>
        <th>Agence de déstination</th>
        <th>Agence de transit</th>
        <th>Status</th>
        <th>Date de dépot</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($envoi_atts as $envoi_att)
      <tr data-status="attente">
          <th scope="row">{{$envoi_att->reference}}</th>
          <td>{{$envoi_att->courrier->type}}</td>
          <td>{{$envoi_att->clientexp->nom}}</td>
          <td>{{$envoi_att->clientdes->nom}}</td>
          <td>{{$envoi_att->agencedep->lieu}}</td>
          <td>{{$envoi_att->transit->tlieu}}</td>
          <td>{{$envoi_att->agencedes->lieu}}</td>
          <td>{{$envoi_att->transit->status}}</td>
          <td>{{$envoi_att->created_at}}</td>
        <td>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#id-{{$envoi_att->id}}">valider</button>
        </td>
      </tr>

      
      

      @foreach ($envoi_envs as $envoi_env)

      <tr data-status="envoye">
        <th scope="row">{{$envoi_env->reference}}</th>
        <td>{{$envoi_env->courrier->type}}</td>
        <td>{{$envoi_env->clientexp->nom}}</td>
        <td>{{$envoi_env->clientdes->nom}}</td>
        <td>{{$envoi_env->agencedep->lieu}}</td>
        <td>{{$envoi_env->transit->tlieu}}</td>
        <td>{{$envoi_env->agencedes->lieu}}</td>
        <td>{{$envoi_env->transit->status}}</td>
        <td>{{$envoi_env->created_at}}</td>
      <td><a href="#" class="btn btn-sm manage">détail</a></td>
      </tr>
      @endforeach

      <div class="modal fade" id="id-{{$envoi_att->id}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="staticBackdropLabel">Validation / réf : {{$envoi_att->reference}} </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-2">
              <form action="{{ route('validate.valider', $envoi_att->id) }}" method="POST" class="form">
              @csrf {{ csrf_field() }}
                  <label for="datedepart" class="form-label">Date de départ : </label>
                  <input type="date" name="date_de_depart" id="datedepart" class="form-control">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
              <button type="submit" class="btn btn-primary">Valider</button>
            </div>
          </form>
          </div>
        </div>
      </div>

      @endforeach
    </tbody>
  </table>
</div>

@endsection