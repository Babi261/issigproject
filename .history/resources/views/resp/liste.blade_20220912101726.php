@extends('layouts.resp')

@section('content')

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

  <table class="table table-striped table-hover">
    <thead>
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
          <td>{{$envoi_att->agencedes->lieu}}</td>
          <td>{{$envoi_att->transit->tlieu}}</td>
          <td>{{$envoi_att->transit->status}}</td>
          <td>{{$envoi_att->created_at}}</td>
        <td><a href="#" class="btn btn-sm manage"> validé</a></td>
      </tr>

      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      <tr data-status="attente">
        <th scope="row">{{$envoi_att->reference}}</th>
        <td>dz</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
        <td>verger</td>
      <td><a href="#" class="btn btn-sm manage"> validé</a></td>
    </tr>
      

      @foreach ($envoi_envs as $envoi_env)

      <tr data-status="envoye">
        <th scope="row">{{$envoi_env->reference}}</th>
        <td>{{$envoi_env->courrier->type}}</td>
        <td>{{$envoi_env->clientexp->nom}}</td>
        <td>{{$envoi_env->clientdes->nom}}</td>
        <td>{{$envoi_env->agencedep->lieu}}</td>
        <td>{{$envoi_env->agencedes->lieu}}</td>
        <td>{{$envoi_env->transit->tlieu}}</td>
        <td>{{$envoi_env->transit->status}}</td>
        <td>{{$envoi_env->created_at}}</td>
      <td><a href="#" class="btn btn-sm manage">détail</a></td>
      </tr>
      @endforeach

      @endforeach
    </tbody>
  </table>
</div>

@endsection