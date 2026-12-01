@extends('layouts.client')

@section('content')
    <section class="journey-hero">
        <div class="journey-hero__copy">
            <span class="journey-eyebrow">Paositra Malagasy</span>
            <h1>Votre courrier, sur la bonne route.</h1>
            <p>
                Préparez votre acheminement en quelques étapes et consultez les informations
                disponibles sur le trajet de votre courrier.
            </p>
            <ul class="journey-trust">
                <li><i class="bi bi-building-check"></i> Réseau d’agences</li>
                <li><i class="bi bi-signpost-2"></i> Itinéraire détaillé</li>
                <li><i class="bi bi-calendar-check"></i> Dates estimées</li>
            </ul>
        </div>

        <div class="journey-card">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <span>Vérifiez les informations demandées, puis réessayez.</span>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="journey-card__heading">
                <span class="journey-card__icon"><i class="bi bi-send"></i></span>
                <div>
                    <h2>Planifier un acheminement</h2>
                    <p>Indiquez les détails de votre envoi.</p>
                </div>
            </div>

            <form class="journey-form" action="{{ route('affichage.resultat') }}" method="post">
                @csrf

                <div class="journey-field">
                    <label class="form-label" for="typecourrier">Type de courrier</label>
                    <select class="form-select" id="typecourrier" name="typecourrier" aria-label="Type de courrier" required>
                        <option value="" disabled {{ old('typecourrier') ? '' : 'selected' }}>Choisir un type</option>
                        <option value="colis" {{ old('typecourrier') === 'colis' ? 'selected' : '' }}>Colis</option>
                        <option value="lettreRapida" {{ old('typecourrier') === 'lettreRapida' ? 'selected' : '' }}>Lettre Rapida</option>
                        <option value="lettreOrdinaire" {{ old('typecourrier') === 'lettreOrdinaire' ? 'selected' : '' }}>Lettre ordinaire</option>
                        <option value="lettreRecommande" {{ old('typecourrier') === 'lettreRecommande' ? 'selected' : '' }}>Lettre recommandée</option>
                        <option value="autreObjet" {{ old('typecourrier') === 'autreObjet' ? 'selected' : '' }}>Autre objet</option>
                        <option value="sps" {{ old('typecourrier') === 'sps' ? 'selected' : '' }}>SPS</option>
                    </select>
                </div>

                <div class="journey-form__grid">
                    <div class="journey-field">
                        <label class="form-label" for="datedep">Date de dépôt</label>
                        <input type="date" class="form-control" id="datedep" name="datedep" value="{{ old('datedep') }}" required>
                    </div>
                    <div class="journey-field">
                        <label class="form-label" for="from-location">Agence de dépôt</label>
                        <select class="form-select" id="from-location" name="agencedep" aria-label="Agence de dépôt" required>
                            <option value="" disabled selected>Choisir une agence</option>
                            @foreach ($agences as $agence)
                                <option value="{{ $agence->lieu }}" {{ old('agencedep') === $agence->lieu ? 'selected' : '' }}>{{ $agence->lieu }} - {{ $agence->dirpm }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="journey-field">
                    <label class="form-label" for="to-location">Agence de destination</label>
                    <select class="form-select" id="to-location" name="agencedes" aria-label="Agence de destination" required>
                        <option disabled value="" {{ old('agencedes') ? '' : 'selected' }}>Choisir une destination</option>
                        @foreach ($agences as $agence)
                            <option value="{{ $agence->lieu }}" {{ old('agencedes') === $agence->lieu ? 'selected' : '' }}>{{ $agence->lieu }} - {{ $agence->dirpm }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="journey-form__footer">
                    <p class="journey-form__hint"><i class="bi bi-info-circle me-1"></i> Les résultats dépendent des informations disponibles.</p>
                    <button class="btn journey-form__submit" type="submit">
                        Afficher le résultat <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
