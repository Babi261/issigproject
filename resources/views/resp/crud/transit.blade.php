@extends('layouts.modification')

@section('content')

<header class="admin-page-heading">
  <p class="admin-page-heading__eyebrow">Données de transport</p>
  <h1>Transits</h1>
  <p>Gérez les étapes intermédiaires et les moyens de transport des itinéraires.</p>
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
            <th scope="col">Moyen (départ)</th>
            <th scope="col">Transit N° 01</th>
            <th scope="col">Moyen N° 01</th>
            <th scope="col">Transit N°2</th>
            <th scope="col">Moyen N° 02</th>
            <th scope="col">Transit N°3</th>
            <th scope="col">Moyen N° 03</th>
            <th scope="col">Transit N° 04</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($transits as $transit)
          <tr>
            <td>{{$transit->agencedep->lieu}}</td>
            <td>{{$transit->agencedes->lieu}}</td>
            <td>{{$transit->moyendep}}</td>
            <td>{{$transit->lieutransit1}}</td>
            <td>{{$transit->moyen1}}</td>
            <td>{{$transit->lieutransit2 ?? '---'}} </td>
            <td>{{$transit->moyen2 ?? '---'}}</td>
            <td>{{$transit->lieutransit3 ?? '---'}} </td>
            <td>{{$transit->moyen3 ?? '---'}}</td>
            <td>{{$transit->lieutransit4 ?? '---'}} </td>
            <td>
              <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#transitEditId-{{$transit->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($transits as $transit)

 <div class="modal fade" id="transitEditId-{{$transit->id}}" tabindex="-1" aria-labelledby="transitEditTitle-{{$transit->id}}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="transitEditTitle-{{$transit->id}}">Modifier transit : {{$transit->agencedep->lieu}} - {{$transit->agencedes->lieu}}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">

            <form action="{{ route('edit.transit') }}" method="post">
                @csrf
                <h2 class="modal-section-title">Détails du transit</h2>
                <input type="hidden" name='id' value="{{$transit->id}}">
              <div class="row pt-3">
                  <div class="col-sm-6">
                    <label class="form-label">Agence de départ : </label>
                    <div class="d-flex">
                      <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
                        <option value="{{$transit->agencedep->id}}">{{$transit->agencedep->lieu}} - {{$transit->agencedep->dirpm}}</option>
                        
                      </select>
                      <select class="form-select" id="floatingSelect" name="moyendep" aria-label="Floating label select example" style="width: 50%;">
                        <option  selected value="{{$transit->moyendep}}">choisir transport</option>
                        <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                        <option value="Taxi-brousse">Taxi-brousse</option>
                        <option value="Moto">Moto</option>
                        <option value="Maritime">Maritime</option>
                      </select> 
                    </div>
                  </div>
          
          
                  {{-- <div class="col-sm-3"></div> --}}
                <div class="col-sm-6"><label class="form-label">Agence de déstination : </label>
                      <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
                        <option value="{{$transit->agencedes->id}}">{{$transit->agencedes->lieu}} - {{$transit->agencedes->dirpm}}</option>
                      </select>
                </div>
                
          
              </div>
          

              <div class="row pt-4">
                  <div class="col-sm-6">
                      <label class="form-label">Transit 1 : </label>
                      <div class="d-flex">
                      <input type="text" class="form-control" name="lieutransit1" value="{{$transit->lieutransit1}}">
                      <select class="form-select" id="floatingSelect" name="moyen1" aria-label="Floating label select example" style="width: 50%;">
                        <option  selected value="{{$transit->moyen1}}">choisir transport</option>
                        <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                        <option value="Taxi-brousse">Taxi-brousse</option>
                        <option value="Moto">Moto</option>
                        <option value="Maritime">Maritime</option>
                      </select> 
                      </div>
                  </div>
                  <div class="col-sm-6">
                      <label class="form-label">Transit 2 : </label>
                      <div class="d-flex">
                        <input type="text" class="form-control" name="lieutransit2" value="{{$transit->lieutransit2}}">
                        <select class="form-select " id="floatingSelect" name="moyen2" aria-label="Floating label select example" style="width: 50%;">
                            <option  selected value="{{$transit->moyen2}}">choisir transport</option>
                        <option   value="">aucun</option>
                          <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                          <option value="Taxi-brousse">Taxi-brousse</option>
                          <option value="Moto">Moto</option>
                          <option value="Maritime">Maritime</option>
                        </select> 
                      </div>
                  </div>
                  <div class="col-sm-3"></div>
              </div>
          
              <div class="row pt-2">
                <div class="col-sm-6">
                    <label class="form-label">Transit 3 : </label>
                    <div class="d-flex">
                    <input type="text" class="form-control" name="lieutransit3" value="{{$transit->lieutransit3}}">
                    <select class="form-select" id="floatingSelect" name="moyen3" aria-label="Floating label select example" style="width: 50%;" >
                      <option  selected value="{{$transit->moyen3}}">choisir transport</option>
                      <option   value="">aucun</option>
                      <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                      <option value="Taxi-brousse">Taxi-brousse</option>
                      <option value="Moto">Moto</option>
                      <option value="Maritime">Maritime</option>
                    </select> 
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Transit 4 : </label>
                    <div class="d-flex">
                      <input type="text" class="form-control" name="lieutransit4" value="{{$transit->lieutransit4}}">
                      <select class="form-select" id="floatingSelect" name="moyen4" aria-label="Floating label select example" style="width: 50%;">
                        <option  selected value="{{$transit->moyen4}}">choisir transport</option>
                        <option   value="">aucun</option>
                        <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                        <option value="Taxi-brousse">Taxi-brousse</option>
                        <option value="Moto">Moto</option>
                        <option value="Maritime">Maritime</option>
                      </select> 
                      </div>
                </div>
                <div class="col-sm-3"></div>
            </div>
          
            </div>
              <div class="d-flex justify-content-end pt-3 pb-3">
                <button class="btn" type="submit">Appliquer</button>
              </div>
            </form>
            
            </div>
             

          </div>
          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach

@endsection