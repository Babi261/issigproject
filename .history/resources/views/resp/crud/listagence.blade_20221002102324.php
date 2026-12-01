@extends('layouts.modification')

@section('content')

<div class=" table-responsive pt-4">
    <table class="table table-bordered">
        <thead class="">
          <tr>
            <th scope="col">Lieu</th>
            <th scope="col">DIRPM</th>
            <th scope="col">CP</th>
            <th scope="col">Moyen</th>
            <th scope="col">Contact</th>
            <th scope="col">E-mail</th>
            <th scope="col">Fréquence (départ)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($agences as $agence)
          <tr>
            <td>{{$agence->lieu}}</td>
            <td>{{$agence->dirpm}}</td>
            <td>{{$agence->codepostal}}</td>

            @php
                $moyens = json_decode($agence->moyen)
            @endphp
            <td>
                @foreach ($moyens as $mt)
                <ul><li>{{$mt}}</li></ul>
                @endforeach
            </td>
            
            <td>{{$agence->contact}}</td>
            <td>{{$agence->email}}</td>
            <td>
              @if ($agence->frequence == 0)
              Tous les jours
              @endif
              @if ($agence->frequence == 1)
              Lundi
              @endif
              @if ($agence->frequence == 2)
              Mardi
              @endif
              @if ($agence->frequence == 3)
              Mercredi
              @endif
              @if ($agence->frequence == 4)
              Jeudi
              @endif
              @if ($agence->frequence == 5)
              Vendredi
              @endif
            </td>
            <td>
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editmodal">Modifier</button></td>
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 <div class="modal fade" id="editmodal">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              <h5>Modal title</h5>
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Assumenda provident praesentium facilis culpa reiciendis iste eveniet sequi tempore sed cumque rem sit soluta repellendus nam dolores est eius, blanditiis quo.</p>
          </div>
          <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
      </div>
  </div>
</div>

<!-- edit modal -->

@endsection