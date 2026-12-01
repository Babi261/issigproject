@extends('layouts.modification')

@section('content')
    <section class="admin-management">
        <header class="admin-management__heading">
            <p class="admin-management__eyebrow">Espace de gestion</p>
            <h1>Gérer les données</h1>
            <p>Choisissez une rubrique pour consulter ou mettre à jour le réseau d’acheminement.</p>
        </header>

        <div class="admin-management__grid">
            <a class="admin-management__card" href="{{ route('list.agence') }}">
                <span class="admin-management__icon"><i class="bi bi-building"></i></span>
                <span>
                    <strong>Agences</strong>
                    <small>Coordonnées et informations des bureaux</small>
                </span>
                <i class="bi bi-arrow-right admin-management__arrow" aria-hidden="true"></i>
            </a>

            <a class="admin-management__card" href="{{ route('list.temptrajet') }}">
                <span class="admin-management__icon"><i class="bi bi-clock"></i></span>
                <span>
                    <strong>Temps de trajet</strong>
                    <small>Distances et durées entre agences</small>
                </span>
                <i class="bi bi-arrow-right admin-management__arrow" aria-hidden="true"></i>
            </a>

            <a class="admin-management__card" href="{{ route('list.edtransit') }}">
                <span class="admin-management__icon"><i class="bi bi-signpost-2"></i></span>
                <span>
                    <strong>Transits</strong>
                    <small>Étapes et moyens de transport</small>
                </span>
                <i class="bi bi-arrow-right admin-management__arrow" aria-hidden="true"></i>
            </a>

            <a class="admin-management__card" href="{{ route('list.parcours') }}">
                <span class="admin-management__icon"><i class="bi bi-bezier2"></i></span>
                <span>
                    <strong>Parcours</strong>
                    <small>Ordre des étapes entre agences</small>
                </span>
                <i class="bi bi-arrow-right admin-management__arrow" aria-hidden="true"></i>
            </a>
        </div>
    </section>
@endsection