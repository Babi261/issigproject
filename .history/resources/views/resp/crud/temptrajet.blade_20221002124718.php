@extends('layouts.modification')

@section('content')
<link rel="stylesheet" href="css/virtual-select.min.css">
<link rel="stylesheet" href="css/multipleform.css">
<div class=" table-responsive pt-4">
    @if (Session::has('status'))
      <div class="alert alert-success">
        {{Session::get('status')}}
      </div>
    @endif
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
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$tmptrajet->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($temptrajets as $tmptrajet)


 <div class="modal fade" id="editId-{{$tmptrajet->id}}">
  <div class="modal-dialog" style="max-width: 80% !important;">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              <h5>Modifier trajet : {{$tmptrajet->agencedepot->lieu}} - {{$tmptrajet->agencedestination->lieu}}</h5>
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">
        <div class="container mt-4">


            <form action="{{ route('trajet.store')}}" method="post">
                @csrf
                <h1>Temps de trajet</h1>
              <div class="row pt-4">
               
                <div class="col-sm-4"><label class="form-label">Agence de dépôt : </label>
                  <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
                    <option disabled selected>départ</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
                </div>
          
                <div class="col-sm-4"><label class="form-label">Agence de déstination : </label>
                  <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
                    <option disabled selected>déstination</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
                </div>
          
                <div class="col-sm-2">
                  <label class="form-label">Distance : </label>
                  <input type="text" class="form-control" name="distance">
                </div>
                <div class="col-sm-2">
                  <label class="form-label">Temps de trajet : </label>
                  <input type="text" class="form-control" name="temptrajet">
                </div>
          
              <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;">
                  <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Ajouter</button>
              </div>
            </form>
          </div>


          </div>
          <div class="modal-footer">
              {{-- <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button> --}}
          </div>
          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach
            <script src="js/virtual-select.min.js"></script>
          <script>
            VirtualSelect.init({ 
          ele: '#multipleSelect' 
                              });
          </script>
@endsection