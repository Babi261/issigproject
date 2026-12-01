@extends('layouts.resp')

@section('content')
    <link rel="stylesheet" href="css/virtual-select.min.css">
    <link rel="stylesheet" href="css/multipleform.css">
<div class="container mt-4 border p-4 rounded pt-4">
            @if ($errors->any())
            
              <div class="alert alert-danger">
            {{-- @foreach ($errors->all() as $error) --}}
                Veuillez remplir les champs.
            {{-- @endforeach --}}
              </div>
            
            @endif

            @if (Session::has('message'))
            <div class="alert alert-success">
              {{Session::get('message')}}
              {{Session::put('message')}}
            </div>
          @endif
    <form action="{{ route('agence.store')}}" method="post">
      @csrf
      <div class="row">
        <h2 style="font-family: Roboto;">Agences</h2>
        <hr>
      </div>

    <div class="row pt-4">
      
      <div class="col-sm-4">
        <label class="form-label">Lieu : </label>
        <input type="text" class="form-control" name="lieu">
      </div>


      <div class="col-sm-3"><label class="form-label">Dirpm : </label>
        <select class="form-select" id="floatingSelect" name="dirpm" aria-label="Floating label select example">
          <option disabled selected>choisir DIRPM</option>
          <option value="Antananarivo">Antananarivo</option>
          <option value="Mahajanga">Mahajanga</option>
          <option value="Toamasina">Toamasina</option>
          <option value="Antsiranana">Antsiranana</option>
          <option value="Toliara">Toliara</option>
          <option value="Fianarantsoa">Fianarantsoa</option>
        </select>
      </div>
      <div class="col-sm-3">

          <label class="form-label">Moyen de transport : </label>
        <select multiple id="multipleSelect" name="moyen[]" placeholder="Choisir transport" data-search="false" data-silent-initial-value-set="true">
          <option value="Voiture (Paositra)">Voiture (Paositra)</option>
          <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
          <option value="Moto">Moto</option>
          <option value="Maritime">Maritime</option>
        </select>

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
        <label class="form-label">Fréquence : </label>
        <select class="form-select" name="freq">
          <option disabled selected>choisir départ</option>
          <option value="0">Tous les jours</option>
          <option value="1">Lundi</option>
          <option value="2">Mardi</option>
          <option value="3">Mercredi</option>
          <option value="4">Jeudi</option>
          <option value="5">Vendredi</option>
        </select>
        {{-- <label class="form-label">Fréquence (Départ) : </label>
        <select multiple id="multipleSelect" name="frequence[]" placeholder="Choisir départ" data-search="false" data-silent-initial-value-set="true">
          <option value="0">Tous les jours</option>
          <option value="1">Lundi</option>
          <option value="2">Mardi</option>
          <option value="3">Mercredi</option>
          <option value="4">Jeudi</option>
          <option value="5">Vendredi</option>
        </select> --}}
      </div>

    </div>

    <div class="row pt-4">
      <div class="col-sm-3">
        <label class="form-label">Latitude : </label>
        <input type="text" class="form-control" name="lat">
      </div>
      <div class="col-sm-3">
        <label class="form-label">Longitude : </label>
        <input type="text" class="form-control" name="long">
      </div>

      <div class="col-sm-4">
        <div class="form-outline">
          <label class="form-label" for="textAreaExample">Description :</label>
          <textarea class="form-control" id="textAreaExample1" rows="5" name="description"></textarea>
        </div>
      </div>
      

      <div class="col-sm-2 pt-5">
        {{-- <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;"> --}}
          <button class="btn mt-4" type="submit" style="margin-right: 0 !important; background-color: #004387; color: whitesmoke; float: right;" >Ajouter</button>
        {{-- </div> --}}
      </div>

    </div>
  
 
</form>
  </div>
    <script src="js/virtual-select.min.js"></script>
  <script>
    VirtualSelect.init({ 
  ele: '#multipleSelect' 
                      });
  </script>
@endsection