@extends('layouts.resp')

@section('content')
<div class="container mt-3">
    <form action="{{ route('transit.store') }}" method="post">
      @csrf
      <h1>Transit</h1>
    <div class="row pt-3">
        <div class="col-sm-3"><label class="form-label">Agence de dépôt : </label>
          <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
        </div>

        <div class="col-sm-3">
          <label class="form-label">Transit 1 : </label>
          <div class="d-flex">
          <input type="text" class="form-control" name="lieutransit1">
          <select class="form-select" id="floatingSelect" name="moyen1" aria-label="Floating label select example" style="width: 50%;">
            <option selected>moyen</option>
            <option value="Voiture (Paositra)">Voiture (Paositra)</option>
            <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
            <option value="Moto">Moto</option>
            <option value="Maritime">Maritime</option>
          </select> 
        </div>
        <div class="col-sm-3"></div>
      <div class="col-sm-3"><label class="form-label">Agence de déstination : </label>
            <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
            </select>
      </div>
      

    </div>




    <div class="row pt-4">
        <div class="col-sm-6">
            <label class="form-label">Transit 1 : </label>
            <div class="d-flex">
            <input type="text" class="form-control" name="lieutransit1">
            <select class="form-select" id="floatingSelect" name="moyen1" aria-label="Floating label select example" style="width: 50%;">
              <option selected>moyen</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
            </div>
        </div>
        <div class="col-sm-6">
            <label class="form-label">Transit 2 : </label>
            <div class="d-flex">
              <input type="text" class="form-control" name="lieutransit2">
              <select class="form-select " id="floatingSelect" name="moyen2" aria-label="Floating label select example" style="width: 50%;">
                <option selected>moyen</option>
                <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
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
          <input type="text" class="form-control" name="lieutransit3">
          <select class="form-select" id="floatingSelect" name="moyen3" aria-label="Floating label select example" style="width: 50%;">
            <option value="">moyen</option>
            <option value="Voiture (Paositra)">Voiture (Paositra)</option>
            <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
            <option value="Moto">Moto</option>
            <option value="Maritime">Maritime</option>
          </select> 
          </div>
      </div>
      <div class="col-sm-6">
          <label class="form-label">Transit 4 : </label>
          <div class="d-flex">
            <input type="text" class="form-control" name="lieutransit4">
            <select class="form-select" id="floatingSelect" name="moyen" aria-label="Floating label select example" style="width: 50%;">
              <option value="">moyen</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
            </div>
      </div>
      <div class="col-sm-3"></div>
  </div>

  </div>
    <div class="d-grid gap-2 col-6 mx-auto  pt-4" style="width: 20%; ">
      <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Ajouter</button>
    </div>
  </form>
  
  </div>
@endsection

