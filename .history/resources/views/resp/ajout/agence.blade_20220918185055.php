@extends('layouts.resp')

@section('content')
<div class="container mt-4">
    <form action="" method="post">
      <h1>Agences</h1>
    <div class="row">
      <div class="col-sm-4 pt-3"><label class="form-label">Lieu : </label><input type="text" class="form-control" name="ref"></div>
      <div class="col-sm-3 pt-3"><label class="form-label">Dirpm : </label>
        <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
          <option value="1">Antananarivo</option>
          <option value="2">Mahajanga</option>
          <option value="3">Toamasina</option>
          <option value="3">Antsiranana</option>
          <option value="3">Toliara</option>
          <option value="3">Fianarantsoa</option>
        </select>
      </div>
      <div class="col-sm-3 pt-3"><label class="form-label">Moyen de transport : </label>
        <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
          <option value="1">Voiture (Paositra)</option>
          <option value="1">Voiture (taxi-brousse)</option>
          <option value="2">Moto</option>
          <option value="2">Maritime</option>
        </select>
      </div>
      <div class="col-sm-2 pt-3"><label class="form-label">Code postal : </label><input type="number" class="form-control" name="ref"></div>
    </div>
    <div class="row">

      <div class="col-sm-4 pt-3">
        <label class="form-label">Contact : </label>
        <input type="text" class="form-control" name="agence_de_depot">
      </div>

      <div class="col-sm-4 pt-3">
        <label class="form-label">E-mail : </label>
        <input type="text" class="form-control" name="agence_de_depot">
      </div>

      <div class="col-sm-4 pt-3">
        <label class="form-label">Fréquence (départ) : </label>
        <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
          <option value="0">Tous les jours</option>
          <option value="1">Lundi</option>
          <option value="2">Mardi</option>
          <option value="3">Mercredi</option>
          <option value="4">Jeudi</option>
          <option value="5">Vendredi</option>
        </select>
      </div>

    </div>
  </form>
  <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%; float: right;">
    <button class="btn mt-4" type="button" style="margin-right: 0 !important; background-color: #004387; color: whitesmoke;">Ajouter</button>
  </div>
  </div>
@endsection