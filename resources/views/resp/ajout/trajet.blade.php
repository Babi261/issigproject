@extends('layouts.resp')

@section('content')
<div class="container mt-4 border p-3 rounded">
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
  <form action="{{ route('trajet.store')}}" method="post">
      @csrf
      <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Données de transport</p>
        <h1>Temps de trajet</h1>
        <p>Renseignez la distance et la durée estimée entre deux agences.</p>
      </header>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Détails du trajet</h2>
    <div class="row pt-4">
      <div class="col-sm-4"><label class="form-label">Agence de dépôt : </label>
        <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
          <option disabled selected>départ</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>

      <div class="col-sm-4"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
          <option disabled selected>déstination</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>

      <div class="col-sm-2">
        <label class="form-label">Distance : </label>
        <input type="text" class="form-control" name="distance">
      </div>
      <div class="col-sm-2">
        <label class="form-label">Temps de trajet : </label>
        <input type="text" class="form-control" name="temptrajet">
      </div>

    </div>
    </section>
    <div class="d-flex justify-content-end pt-3">
      <button class="btn" type="submit">Ajouter</button>
    </div>
  </form>
  </div>
@endsection