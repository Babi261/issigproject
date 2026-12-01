@extends('layouts.resp')

@section('content')
<div class="container mt-4 border p-4 rounded">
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
            <div class="alert alert-success">
              {{Session::get('message')}}
            </div>
            @endif
    <form action="{{ route('transit.store') }}" method="post">
      @csrf
      <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Données de transport</p>
        <h1>Créer un transit</h1>
        <p>Définissez les agences et les moyens de transport utilisés sur ce trajet.</p>
      </header>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Agences de départ et d’arrivée</h2>
    <div class="row g-3 pt-3">
        <div class="col-sm-6">
          <label class="form-label">Agence de départ : </label>
          <div class="d-flex">
            <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
              <option disabled selected>Départ</option>
              @foreach ($agences as $agence)
              <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
              @endforeach
            </select>
            <select class="form-select" id="moyendep" name="moyendep" aria-label="Transport au départ">
              <option disabled selected value>Transport</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Taxi-brousse">Taxi-brousse</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
          </div>
        </div>


        {{-- <div class="col-sm-3"></div> --}}
      <div class="col-sm-6"><label class="form-label">Agence de déstination : </label>
            <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
              <option disabled selected>Déstination</option>
              @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
               @endforeach
            </select>
      </div>
      

    </div>

    </section>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Étapes intermédiaires</h2>
    <div class="row g-3 pt-4">
        <div class="col-sm-6">
            <label class="form-label">Transit 1 : </label>
            <div class="d-flex">
            <input type="text" class="form-control" name="lieutransit1">

            {{-- <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
              <option disabled selected>Transit</option>
              @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
               @endforeach
            </select> --}}

            <select class="form-select" id="moyen1" name="moyen1" aria-label="Moyen de transport du transit 1">
              <option disabled selected value>Transport</option>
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
              <input type="text" class="form-control" name="lieutransit2">
              <select class="form-select" id="moyen2" name="moyen2" aria-label="Moyen de transport du transit 2">
                <option disabled selected value>Transport</option>
                <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                <option value="Taxi-brousse">Taxi-brousse</option>
                <option value="Moto">Moto</option>
                <option value="Maritime">Maritime</option>
              </select> 
            </div>
        </div>
    </div>

    <div class="row g-3 pt-3">
      <div class="col-sm-6">
          <label class="form-label">Transit 3 : </label>
          <div class="d-flex">
          <input type="text" class="form-control" name="lieutransit3">
          <select class="form-select" id="moyen3" name="moyen3" aria-label="Moyen de transport du transit 3">
            <option disabled selected value>Transport</option>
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
            <input type="text" class="form-control" name="lieutransit4">
            <select class="form-select" id="moyen4" name="moyen4" aria-label="Moyen de transport du transit 4">
              <option disabled selected value>Transport</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Taxi-brousse">Taxi-brousse</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
            </div>
      </div>
  </div>

  </section>
    <div class="d-flex justify-content-end pt-3">
      <button class="btn" type="submit">Ajouter</button>
    </div>
  </form>
  
  </div>
@endsection

