@extends('layouts.modification')

@section('content')
<link rel="stylesheet" href="css/virtual-select.min.css">
<link rel="stylesheet" href="css/multipleform.css">
<div class=" table-responsive pt-4">
  <h4>Agences</h4>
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
            <th scope="col">trajet</th>
            <th scope="col">Moyen</th>
            <th scope="col">Contact</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($parcours as $parcour)
          <tr>
            <td>{{$parcour->agencedep->lieu}}</td>
            <td>{{$parcour->agencedes->lieu}}</td>
            @php
                $lieuparcours = json_decode($parcour->trajet)
            @endphp
            <td>
                @foreach ($lieuparcours as $lp)
                <ul><li>{{$lp}}</li></ul>
                @endforeach
            </td>
            
            <td>
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$parcour->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($parcours as $parcour)

 @php
 $moyentrans = json_decode($parcour->trajet)
@endphp
 <div class="modal fade" id="editId-{{$parcour->id}}">
  <div class="modal-dialog" style="max-width: 80% !important;">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              {{-- <h5>Modifier agence : {{$agence->lieu}}</h5> --}}
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">
        <div class="container mt-4">


        
          </div>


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