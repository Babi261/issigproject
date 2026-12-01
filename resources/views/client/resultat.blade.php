@extends('layouts.client')

@section('content')
@php
    $acheminement = $acheminements->first();
@endphp

@if ($acheminement)
    @php
        $departure = $acheminement->trajet->agencedepot;
        $destination = $acheminement->trajet->agencedestination;
        $transit = $acheminement->transit;
        $transferStops = collect([
            $transit->lieutransit1,
            $transit->lieutransit2,
            $transit->lieutransit3,
            $transit->lieutransit4,
        ])->reject(function ($stop) {
            return !filled($stop) || (string) $stop === '0';
        })->values();
        $stops = collect([$departure->lieu])->concat($transferStops)->push($destination->lieu)->values();
        $transportModes = collect([
            $transit->moyendep,
            $transit->moyen1,
            $transit->moyen2,
            $transit->moyen3,
            $transit->moyen4,
        ]);
        $frequencyLabels = [
            0 => 'Tous les jours',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
        ];
        $typeLabels = [
            'colis' => 'Colis',
            'lettreRapida' => 'Lettre Rapida',
            'lettreOrdinaire' => 'Lettre ordinaire',
            'lettreRecommande' => 'Lettre recommandée',
            'autreObjet' => 'Autre objet',
            'sps' => 'SPS',
        ];
        $courierHub = in_array($typecourrier, ['colis', 'lettreRapida', 'autreObjet'], true)
            ? 'CTPR'
            : 'CENTRI';
    @endphp

    <input type="hidden" id="lat" value="{{ $latitude }}">
    <input type="hidden" id="long" value="{{ $longitude }}">
    <input type="hidden" id="contact" value="{{ $contact }}">
    <input type="hidden" id="lieux" value="{{ $lieux }}">
    <input type="hidden" id="latstart" value="{{ $departure->lat }}">
    <input type="hidden" id="longstart" value="{{ $departure->long }}">
    <input type="hidden" id="latend" value="{{ $destination->lat }}">
    <input type="hidden" id="longend" value="{{ $destination->long }}">

    <div class="journey-result">
        <header class="journey-result__header">
            <div>
                <span class="journey-result__eyebrow">Paositra Malagasy · Résultat</span>
                <h1>Votre itinéraire postal</h1>
                <p>Voici les étapes prévues pour votre acheminement.</p>
            </div>
            <span class="journey-result__type">
                <i class="bi bi-envelope-paper" aria-hidden="true"></i>
                {{ $typeLabels[$typecourrier] ?? 'Courrier' }}
            </span>
        </header>

        <section class="journey-result__route" aria-label="Agences de départ et de destination">
            <article class="journey-result__endpoint">
                <span class="journey-result__label"><i class="bi bi-geo-alt" aria-hidden="true"></i> Départ</span>
                <h2>{{ $departure->lieu }}</h2>
                <p>{{ $departure->dirpm }}</p>
                @if ($departure->contact)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $departure->contact) }}">
                        <i class="bi bi-telephone" aria-hidden="true"></i> {{ $departure->contact }}
                    </a>
                @endif
            </article>

            <div class="journey-result__connector" aria-hidden="true">
                <span></span>
                <i class="bi bi-send-fill"></i>
                <span></span>
            </div>

            <article class="journey-result__endpoint journey-result__endpoint--destination">
                <span class="journey-result__label"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Destination</span>
                <h2>{{ $destination->lieu }}</h2>
                <p>{{ $destination->dirpm }}</p>
                @if ($destination->contact)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $destination->contact) }}">
                        <i class="bi bi-telephone" aria-hidden="true"></i> {{ $destination->contact }}
                    </a>
                @endif
            </article>
        </section>

        <section class="journey-result__timeline" aria-label="Dates estimées">
            <article class="journey-result__date">
                <span class="journey-result__date-icon"><i class="bi bi-calendar2-minus" aria-hidden="true"></i></span>
                <div>
                    <p>Date de dépôt</p>
                    <h3>{{ ucfirst($datedep) }}</h3>
                </div>
            </article>
            <article class="journey-result__date">
                <span class="journey-result__date-icon"><i class="bi bi-truck" aria-hidden="true"></i></span>
                <div>
                    <p>Départ prévu</p>
                    <h3>{{ ucfirst($datedepart) }}</h3>
                </div>
            </article>
            <article class="journey-result__date journey-result__date--delivery">
                <span class="journey-result__date-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                <div>
                    <p>Livraison estimée</p>
                    <h3>{{ ucfirst($datelivs) }}</h3>
                </div>
            </article>
        </section>

        <section class="journey-result__metrics" aria-label="Résumé du trajet">
            <article class="journey-result__metric">
                <span><i class="bi bi-signpost-2" aria-hidden="true"></i> Distance</span>
                <strong>{{ $acheminement->trajet->distance }} <small>km</small></strong>
            </article>
            <article class="journey-result__metric">
                <span><i class="bi bi-clock" aria-hidden="true"></i> Durée du trajet</span>
                <strong>{{ $acheminement->trajet->temptrajet }} <small>{{ $acheminement->trajet->temptrajet > 1 ? 'jours' : 'jour' }}</small></strong>
            </article>
            <article class="journey-result__metric">
                <span><i class="bi bi-calendar-week" aria-hidden="true"></i> Fréquence au départ</span>
                <strong>{{ $frequencyLabels[$departure->frequence] ?? 'Non renseignée' }}</strong>
            </article>
        </section>

        <section class="journey-result__details">
            <div class="journey-result__section-heading">
                <div>
                    <span class="journey-result__eyebrow">Détails du parcours</span>
                    <h2>Les étapes de votre courrier</h2>
                </div>
                <span class="journey-result__hub"><i class="bi bi-building" aria-hidden="true"></i> Passage par {{ $courierHub }}</span>
            </div>

            <ol class="journey-result__steps">
                @for ($index = 0; $index < $stops->count(); $index++)
                    <li class="journey-result__step">
                        <span class="journey-result__step-marker">{{ $index + 1 }}</span>
                        <div class="journey-result__step-content">
                            <span class="journey-result__step-kind">
                                @if ($index === 0)
                                    Agence de départ
                                @elseif ($index === $stops->count() - 1)
                                    Agence de destination
                                @else
                                    Transit
                                @endif
                            </span>
                            <strong>{{ $stops->get($index) }}</strong>
                            @if ($index < $stops->count() - 1)
                                <span class="journey-result__step-mode">
                                    <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
                                    {{ $transportModes->get($index) ?: 'Transport à confirmer' }}
                                </span>
                            @endif
                        </div>
                    </li>
                @endfor
            </ol>

            @if ($parcours->isNotEmpty())
                <div class="journey-result__route-notes">
                    <h3><i class="bi bi-signpost-split" aria-hidden="true"></i> Parcours détaillé</h3>
                    @foreach ($parcours as $parcour)
                        @php
                            $routeSteps = json_decode($parcour->trajet, true) ?? [];
                        @endphp
                        @if (count($routeSteps))
                            <ul>
                                @foreach ($routeSteps as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>

        <footer class="journey-result__actions">
            <a class="btn journey-result__back" href="{{ route('formulaire.client') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Nouvel acheminement
            </a>
            <button type="button" class="btn journey-result__map-button" data-bs-toggle="modal" data-bs-target="#mapmodal">
                <i class="bi bi-map" aria-hidden="true"></i> Voir le trajet sur la carte
            </button>
        </footer>
    </div>

    <div class="modal fade journey-result__map-modal" id="mapmodal" tabindex="-1" aria-labelledby="mapModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="journey-result__eyebrow">Carte du trajet</span>
                        <h2 class="modal-title" id="mapModalTitle">{{ $departure->lieu }} <i class="bi bi-arrow-right" aria-hidden="true"></i> {{ $destination->lieu }}</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div id="map" aria-label="Carte de l’itinéraire entre les deux agences"></div>
                </div>
            </div>
        </div>
    </div>
@else
    <section class="journey-result journey-result--empty">
        <span class="journey-result__empty-icon"><i class="bi bi-signpost-split" aria-hidden="true"></i></span>
        <h1>Aucun itinéraire disponible</h1>
        <p>Nous n’avons pas trouvé de plan pour cette demande. Essayez un autre trajet.</p>
        <a class="btn journey-result__map-button" href="{{ route('formulaire.client') }}">Modifier la recherche</a>
    </section>
@endif
@endsection
