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
    
<form action="{{ route('acheminement.store') }}" method="post">
    @csrf
    <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Planification</p>
        <h1>Nouveau plan d’acheminement</h1>
        <p>Associez les agences concernées pour rendre ce trajet disponible.</p>
    </header>
<section class="admin-form-section">
    <h2 class="admin-form-section__title">Agences du trajet</h2>
<div class="row pt-4">
    {{-- <div class="col-sm-4 pt-3">
        <label class="form-label">Type courrier : </label>
        <select class="form-select" id="floatingSelect" name="typecourrier" aria-label="Floating label select example">
            <option disabled selected value>Type</option>
            <option value="LettreRap">Lettre Rapida</option>
            <option value="Colis">Colis</option>
            <option value="LettreOrd">Lettre Ordinaire</option>
            <option value="LettreRe">Lettre Recommandé</option>
            <option value="AO">Autre Objet</option>
            <option value="SPS">SPS</option>
          </select>
    </div> --}}
    <div class="col-sm-6 pt-3"><label class="form-label">Agence de dépot : </label>
        <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
            <option disabled selected>Départ</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
    <div class="col-sm-6 pt-3"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
            <option disabled selected>Déstination</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
</div>
</section>

<div class="d-flex justify-content-end pt-3">
    <button class="btn" type="submit">Ajouter</button>
</div>
</form>
</div>
@endsection