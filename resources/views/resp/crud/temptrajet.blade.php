@extends('layouts.modification')

@section('content')

<header class="admin-page-heading">
  <p class="admin-page-heading__eyebrow">Données de transport</p>
  <h1>Temps de trajet</h1>
  <p>Consultez les distances et durées estimées entre les agences.</p>
</header>
<div class=" table-responsive pt-4">
    @if (Session::has('status'))
      <div class="alert alert-success">
        {{Session::get('status')}}
      </div>
    @endif
    <div class="pt-2"></div>
    <table class="table table-bordered">
        <thead class="">
          <tr>
            <th scope="col">Agence de départ</th>
            <th scope="col">Agence de déstination</th>
            <th scope="col">Distance</th>
            <th scope="col">Temps de trajet</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($temptrajets as $tmptrajet)
          <tr>
            <td>{{$tmptrajet->agencedepot->lieu}}</td>
            <td>{{$tmptrajet->agencedestination->lieu}}</td>
            <td>{{$tmptrajet->distance}} km</td>
            <td>{{$tmptrajet->temptrajet}}j</td>
            <td>
              <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#trajetEditId-{{$tmptrajet->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($temptrajets as $tmptrajet)

 <div class="modal fade" id="trajetEditId-{{$tmptrajet->id}}" tabindex="-1" aria-labelledby="trajetEditTitle-{{$tmptrajet->id}}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="trajetEditTitle-{{$tmptrajet->id}}">Modifier trajet : {{$tmptrajet->agencedepot->lieu}} - {{$tmptrajet->agencedestination->lieu}}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">

            <form action="{{route('edit.trajet')}}" method="post">
                @csrf
                <h2 class="modal-section-title">Détails du trajet</h2>
              <div class="row pt-4">
               <input type="hidden" name="id" value="{{$tmptrajet->id}}">
                <div class="col-sm-4"><label class="form-label">Agence de dépôt : </label>
                  <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">    
                    <option value="{{$tmptrajet->agencedepot->lieu}}" selected>{{$tmptrajet->agencedepot->lieu}}</option>
                    
                  </select>
                </div>
          
                <div class="col-sm-4"><label class="form-label">Agence de déstination : </label>
                  <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
                    <option value="{{$tmptrajet->agencedestination->lieu}}" selected>{{$tmptrajet->agencedestination->lieu}}</option>
                  </select>
                </div>
          
                <div class="col-sm-2">
                  <label class="form-label">Distance : </label>
                  <input type="text" class="form-control" name="distance" value="{{$tmptrajet->distance}}">
                </div>
                <div class="col-sm-2">
                  <label class="form-label">Temps de trajet : </label>
                  <input type="text" class="form-control" name="temptrajet" value="{{$tmptrajet->temptrajet}}">
                </div>
          
              <div class="d-flex justify-content-end pt-3">
                  <button class="btn" type="submit">Appliquer</button>
              </div>

              </div>
            </form>

          </div>
          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach

@endsection