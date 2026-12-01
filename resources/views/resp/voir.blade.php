@extends('layouts.resp')

@section('content')



<div class="container mt-4 border p-3 rounded">
<form action="{{route('affichage.plan')}}" method="post">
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
    @csrf
    <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Consultation</p>
        <h1>Rechercher un plan d’acheminement</h1>
        <p>Saisissez les informations du courrier pour consulter son itinéraire.</p>
    </header>
<section class="admin-form-section">
    <h2 class="admin-form-section__title">Critères de recherche</h2>
<div class="row pt-4">
    <div class="col-sm-4 pt-3"><label class="form-label">Type courrier : </label>
        <select class="form-select" id="typecourrier" name="typecourrier" aria-label="Type de courrier" required>
            <option value="" disabled {{ old('typecourrier') ? '' : 'selected' }}>Choisir type courrier</option>
            <option value="lettreRapida" {{ old('typecourrier') === 'lettreRapida' ? 'selected' : '' }}>Lettre Rapida</option>
            <option value="colis" {{ old('typecourrier') === 'colis' ? 'selected' : '' }}>Colis</option>
            <option value="lettreOrdinaire" {{ old('typecourrier') === 'lettreOrdinaire' ? 'selected' : '' }}>Lettre Ordinaire</option>
            <option value="lettreRecommande" {{ old('typecourrier') === 'lettreRecommande' ? 'selected' : '' }}>Lettre Recommandé</option>
            <option value="autreObjet" {{ old('typecourrier') === 'autreObjet' ? 'selected' : '' }}>Autre Objet</option>
            <option value="sps" {{ old('typecourrier') === 'sps' ? 'selected' : '' }}>SPS</option>
          </select>
    </div>
    <div class="col-sm-4 pt-3"><label class="form-label">Agence de dépot : </label>
        <select class="form-select" id="from-location" name="agencedep" aria-label="Agence de dépôt" required>
            <option value="" disabled {{ old('agencedep') ? '' : 'selected' }}>Départ</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}" {{ old('agencedep') === $agence->lieu ? 'selected' : '' }}>{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
    <div class="col-sm-4 pt-3"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="to-location" name="agencedes" aria-label="Agence de destination" required>
            <option disabled value="" {{ old('agencedes') ? '' : 'selected' }}>Destination</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}" {{ old('agencedes') === $agence->lieu ? 'selected' : '' }}>{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
</div>

<div class="row g-3 pt-2">
    <div class="col-sm-4 pt-3">
        <label class="form-label">Date de dépot :</label>
        <input type="date" class="form-control" name="datedep" value="{{ old('datedep') }}" required>
    </div>
    <div class="col-12 d-flex justify-content-end pt-3">
        <button class="btn" type="submit">Afficher</button>
    </div>
</div>
</section>
</form>
</div>
@endsection