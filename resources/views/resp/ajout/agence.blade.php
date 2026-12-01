@extends('layouts.resp')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/virtual-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/multipleform.css') }}">
<div class="container mt-4 border p-4 rounded pt-4">
            @if ($errors->any())
              <div class="alert alert-danger" role="alert">
                <p class="mb-1">Veuillez corriger les champs suivants :</p>
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            @if (Session::has('message'))
              <div class="alert alert-success" role="status">{{ session('message') }}</div>
          @endif
    <form action="{{ route('agence.store')}}" method="post">
      @csrf
      <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Réseau Paositra</p>
        <h1>Ajouter une agence</h1>
        <p>Enregistrez les coordonnées, le calendrier et les moyens de transport du bureau.</p>
      </header>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Informations principales</h2>
    <div class="row pt-4">
      
      <div class="col-sm-4">
        <label class="form-label" for="lieu">Lieu :</label>
        <input type="text" class="form-control" id="lieu" name="lieu" value="{{ old('lieu') }}" required>
      </div>


      <div class="col-sm-3"><label class="form-label" for="dirpm">DIRPM :</label>
        <select class="form-select" id="dirpm" name="dirpm" aria-label="DIRPM" required>
          <option value="" disabled {{ old('dirpm') ? '' : 'selected' }}>Choisir DIRPM</option>
          <option value="Antananarivo" {{ old('dirpm') === 'Antananarivo' ? 'selected' : '' }}>Antananarivo</option>
          <option value="Mahajanga" {{ old('dirpm') === 'Mahajanga' ? 'selected' : '' }}>Mahajanga</option>
          <option value="Toamasina" {{ old('dirpm') === 'Toamasina' ? 'selected' : '' }}>Toamasina</option>
          <option value="Antsiranana" {{ old('dirpm') === 'Antsiranana' ? 'selected' : '' }}>Antsiranana</option>
          <option value="Toliara" {{ old('dirpm') === 'Toliara' ? 'selected' : '' }}>Toliara</option>
          <option value="Fianarantsoa" {{ old('dirpm') === 'Fianarantsoa' ? 'selected' : '' }}>Fianarantsoa</option>
        </select>
      </div>
      <div class="col-sm-3">

          <label class="form-label" for="multipleSelect-moyen">Moyen de transport :</label>
        <select multiple id="multipleSelect-moyen" name="moyen[]" placeholder="Choisir transport" data-search="false" data-silent-initial-value-set="true">
          <option value="Voiture (Paositra)" {{ in_array('Voiture (Paositra)', (array) old('moyen', [])) ? 'selected' : '' }}>Voiture (Paositra)</option>
          <option value="Voiture (taxi-brousse)" {{ in_array('Voiture (taxi-brousse)', (array) old('moyen', [])) ? 'selected' : '' }}>Voiture (taxi-brousse)</option>
          <option value="Moto" {{ in_array('Moto', (array) old('moyen', [])) ? 'selected' : '' }}>Moto</option>
          <option value="Maritime" {{ in_array('Maritime', (array) old('moyen', [])) ? 'selected' : '' }}>Maritime</option>
        </select>

      </div>
      
      <div class="col-sm-2"><label class="form-label" for="codepostal">Code postal :</label><input type="text" class="form-control" id="codepostal" name="codepostal" value="{{ old('codepostal') }}" required></div>
    </div>
    </section>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Contact et fréquence</h2>
    <div class="row pt-4">

      <div class="col-sm-4">
        <label class="form-label" for="contact">Contact :</label>
        <input type="text" class="form-control" id="contact" name="contact" value="{{ old('contact') }}">
      </div>

      <div class="col-sm-4">
        <label class="form-label" for="email">E-mail :</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
      </div>

      <div class="col-sm-4">
        <label class="form-label" for="freq">Fréquence :</label>
        <select class="form-select" id="freq" name="freq" required>
          <option value="" disabled {{ old('freq') === null ? 'selected' : '' }}>Choisir départ</option>
          <option value="0" {{ old('freq') === '0' ? 'selected' : '' }}>Tous les jours</option>
          <option value="1" {{ old('freq') === '1' ? 'selected' : '' }}>Lundi</option>
          <option value="2" {{ old('freq') === '2' ? 'selected' : '' }}>Mardi</option>
          <option value="3" {{ old('freq') === '3' ? 'selected' : '' }}>Mercredi</option>
          <option value="4" {{ old('freq') === '4' ? 'selected' : '' }}>Jeudi</option>
          <option value="5" {{ old('freq') === '5' ? 'selected' : '' }}>Vendredi</option>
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

    </section>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Localisation</h2>
    <div class="row pt-4">
      <div class="col-sm-3">
        <label class="form-label" for="lat">Latitude :</label>
        <input type="number" step="any" class="form-control" id="lat" name="lat" value="{{ old('lat') }}" required>
      </div>
      <div class="col-sm-3">
        <label class="form-label" for="long">Longitude :</label>
        <input type="number" step="any" class="form-control" id="long" name="long" value="{{ old('long') }}" required>
      </div>

      <div class="col-sm-4">
        <div class="form-outline">
          <label class="form-label" for="description">Description :</label>
          <textarea class="form-control" id="description" rows="5" name="description">{{ old('description') }}</textarea>
        </div>
      </div>
      

      <div class="col-12 col-sm-2 d-flex align-items-end justify-content-end pt-3">
        {{-- <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;"> --}}
          <button class="btn" type="submit">Ajouter</button>
        {{-- </div> --}}
      </div>

    </div>
    </section>
  
 
</form>
  </div>
    <script src="{{ asset('js/virtual-select.min.js') }}"></script>
  <script>
    VirtualSelect.init({ 
  ele: '#multipleSelect-moyen' 
                      });
  </script>
@endsection