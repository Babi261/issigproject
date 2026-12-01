@extends('layouts.resp')

@section('content')

<!-- CSS only -->
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous"> --}}
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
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
          <th scope="col">Status</th>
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
          <td>
            @if ($envoi->status ==0)
               <span style="background-color: orangered;"> en attente</span>
            @else
              <span style="background-color: green;">Validé</span>
            @endif
          </td>
          <td>{{date('d-m', strtotime($envoi->created_at))}}</td>
          
          <td>
          {{-- <a href="{{route('validate', $envoi->id)}}" class="btn btn-primary">valider</a> --}}
          @if ($envoi->status ==0)
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#id-{{$envoi->id}}">
            Valider
          </button>
          @else
          <h5 style="text-align: center; color: grey;">validé</h5>
          @endif
          </td>
        </tr>




        @endforeach
      </tbody>
  </table>

  </div>
    
</div>


@foreach ($envois as $envoi)
<div class="modal fade" id="id-{{$envoi->id}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel" style="color: black;">Validation / réf : {{$envoi->reference}} </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pb-2">
        <form action="{{ route('validate.valider', $envoi->id) }}" method="POST" class="form">
        @csrf {{ csrf_field() }}
            <label for="datedepart" class="form-label" style="color: black;">Date de départ : </label>
            <input type="date" name="date_de_depart" id="datedepart" class="form-control">
            <div class="input-group pt-4">
              <label for="moyen" class="form-label" style="color: black;">Moyen de transport : </label>
              <select class="select" name="moyen" aria-label="Default select example">
                <option value="Vehicule">Véhicule</option>
                <option value="Maritime">Maritime</option>
              </select>
            </div>
            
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

@endsection