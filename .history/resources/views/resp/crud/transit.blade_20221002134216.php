@extends('layouts.modification')

@section('content')

<div class=" table-responsive pt-4">
    <h4>Transit</h4>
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
            <th scope="col">Moyen (départ)</th>
            <th scope="col">Transit N°1</th>
            <th scope="col">Transit N°2</th>
            <th scope="col">Transit N°3</th>
            <th scope="col">Transit N°4</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($transits as $transit)
          <tr>
            <td>{{$transit->agencedep->lieu}}</td>
            <td>{{$transit->agencedes->lieu}}</td>
            <td>{{$transit->moyendep}}</td>
            <td>{{$transit->lieutransit1}}j</td>
            <td>{{$transit->moyen1}}</td>
            <td>{{$transit->lieutransit2}}j</td>
            <td>{{$transit->moyen2}}</td>
            <td>{{$transit->lieutransit3}}j</td>
            <td>{{$transit->mmoyen3}}</td>
            <td>{{$transit->lieutransit4}}j</td>
            <td>
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#transitEditId-{{$transit->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($temptrajets as $tmptrajet)

 <div class="modal fade" id="transitEditId-{{$tmptrajet->id}}">
  <div class="modal-dialog" style="max-width: 80% !important;">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              <h5>Modifier trajet : {{$tmptrajet->agencedepot->lieu}} - {{$tmptrajet->agencedestination->lieu}}</h5>
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">

            <form action="{{route('edit.trajet')}}" method="post">
                @csrf
                <h1>Temps de trajet</h1>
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
          
              <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;">
                  <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Appliquer</button>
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