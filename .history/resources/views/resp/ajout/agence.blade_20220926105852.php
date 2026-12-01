@extends('layouts.resp')

@section('content')
<div class="container mt-4">
    <form action="{{ route('agence.store')}}" method="post">
      @csrf
      <h1>Agences</h1>
    <div class="row pt-4">
      <div class="col-sm-4"><label class="form-label">Lieu : </label><input type="text" class="form-control" name="lieu"></div>
      <div class="col-sm-3"><label class="form-label">Dirpm : </label>
        <select class="form-select" id="floatingSelect" name="dirpm" aria-label="Floating label select example">
          <option value="Antananarivo">Antananarivo</option>
          <option value="Mahajanga">Mahajanga</option>
          <option value="Toamasina">Toamasina</option>
          <option value="Antsiranana">Antsiranana</option>
          <option value="Toliara">Toliara</option>
          <option value="Fianarantsoa">Fianarantsoa</option>
        </select>
      </div>
      <div class="col-sm-3"><label class="form-label">Moyen de transport : </label>
        {{-- <select class="form-select  form-label" id="floatingSelect" multiple="multiple" name="moyen" aria-label="Floating label select example">
          <option value="Voiture (Paositra)">Voiture (Paositra)</option>
          <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
          <option value="Moto">Moto</option>
          <option value="Maritime">Maritime</option>
        </select> --}}
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-md-6 text-center mb-5">
              <h2 class="heading-section">Multiselect #04</h2>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4 d-flex justify-content-center align-items-center">
              <select class="selectpicker" multiple>
                <option>Toronto</option>
                <option>Bucharest</option>
                <option>Paris</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-sm-2"><label class="form-label">Code postal : </label><input type="text" class="form-control" name="codepostal"></div>
    </div>
    <div class="row pt-4">

      <div class="col-sm-4">
        <label class="form-label">Contact : </label>
        <input type="text" class="form-control" name="contact">
      </div>

      <div class="col-sm-4">
        <label class="form-label">E-mail : </label>
        <input type="text" class="form-control" name="email">
      </div>

      <div class="col-sm-4">
        <label class="form-label">Fréquence (départ) : </label>
        <select class="form-select" id="floatingSelect" name="frequence" aria-label="Floating label select example">
          <option value="0">Tous les jours</option>
          <option value="1">Lundi</option>
          <option value="2">Mardi</option>
          <option value="3">Mercredi</option>
          <option value="4">Jeudi</option>
          <option value="5">Vendredi</option>
        </select>
      </div>

    </div>

    <div class="row pt-4">
      <div class="col-sm-5">
        <div class="form-outline">
          <label class="form-label" for="textAreaExample">Description :</label>
          <textarea class="form-control" id="textAreaExample1" rows="5"></textarea>
        </div>
      </div>

      <div class="col-sm-7 pt-5">
        {{-- <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;"> --}}
          <button class="btn mt-4" type="submit" style="margin-right: 0 !important; background-color: #004387; color: whitesmoke; float: right;" >Ajouter</button>
        {{-- </div> --}}
      </div>

    </div>
  
 
</form>
  </div>
@endsection