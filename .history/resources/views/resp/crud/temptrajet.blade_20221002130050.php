@extends('layouts.modification')

@section('content')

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
            {{-- <script src="js/virtual-select.min.js"></script>
          <script>
            VirtualSelect.init({ 
          ele: '#multipleSelect' 
                              });
          </script> --}}
@endsection