@extends('layouts.client')
@section('content')
    <input type="hidden" id="lat" value="{{$latitude}}">
    <input type="hidden" id="long" value="{{$longitude}}">
    <input type="hidden" id="contact" value="{{$contact}}">
    <input type="hidden" id="lieux" value="{{$lieux}}">
    <div class="agency-directory">
        <header class="agency-directory__header">
            <div>
                <span class="agency-directory__eyebrow">Réseau Paositra Malagasy</span>
                <h1 class="agency-directory__title">Nos agences, partout à Madagascar</h1>
                <p class="agency-directory__intro">Explorez la carte et retrouvez les coordonnées des agences par direction régionale.</p>
            </div>
            <span class="agency-directory__badge"><i class="bi bi-geo-alt" aria-hidden="true"></i> 6 directions régionales</span>
        </header>

        <section class="agency-map-card" aria-labelledby="agencyMapTitle">
            <div class="agency-map-card__heading">
                <div>
                    <h2 id="agencyMapTitle">Carte des agences</h2>
                    <p>Zoomez et déplacez la carte pour explorer le réseau.</p>
                </div>
                <span class="agency-map-card__hint"><i class="bi bi-mouse" aria-hidden="true"></i> Carte interactive</span>
            </div>
            <div class="agency-map-card__canvas">
                <div id="map" aria-label="Carte interactive des agences Paositra Malagasy"></div>
            </div>
        </section>

        <section class="agency-directory__regions" aria-labelledby="agencyRegionsTitle">
            <div class="agency-directory__section-heading">
                <div>
                    <span class="agency-directory__eyebrow">Le réseau</span>
                    <h2 id="agencyRegionsTitle">Agences par direction régionale</h2>
                </div>
                <p>Coordonnées des points de service disponibles.</p>
            </div>
            <div class="row agency-directory__grid">
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Antananarivo</h2>
                        <span>{{ $dirpmtana->count() }} agences</span>
                    </div>
                    @foreach ($dirpmtana as $dptana)
                        <p class="agency-region__office">{{ $dptana->lieu }} <span>{{ $dptana->contact }}</span></p>
                    @endforeach
                </div>
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Mahajanga</h2>
                        <span>{{ $dirpmjanga->count() }} agences</span>
                    </div>
                    @foreach ($dirpmjanga as $dpjanga)
                        <p class="agency-region__office">{{ $dpjanga->lieu }} <span>{{ $dpjanga->contact }}</span></p>
                    @endforeach
                </div>
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Antsiranana</h2>
                        <span>{{ $dirpmdiego->count() }} agences</span>
                    </div>
                    @foreach ($dirpmdiego as $dpdiego)
                        <p class="agency-region__office">{{ $dpdiego->lieu }} <span>{{ $dpdiego->contact }}</span></p>
                    @endforeach
                </div>
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Toamasina</h2>
                        <span>{{ $dirpmtamatave->count() }} agences</span>
                    </div>
                    @foreach ($dirpmtamatave as $dptamatave)
                        <p class="agency-region__office">{{ $dptamatave->lieu }} <span>{{ $dptamatave->contact }}</span></p>
                    @endforeach
                </div>
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Fianarantsoa</h2>
                        <span>{{ $dirpmfianarantsoa->count() }} agences</span>
                    </div>
                    @foreach ($dirpmfianarantsoa as $dpfianarantsoa)
                        <p class="agency-region__office">{{ $dpfianarantsoa->lieu }} <span>{{ $dpfianarantsoa->contact }}</span></p>
                    @endforeach
                </div>
                <div class="col-12 col-sm-6 col-lg-4 agency-region">
                    <div class="agency-region__title">
                        <h2>Toliara</h2>
                        <span>{{ $dirpmtoliara->count() }} agences</span>
                    </div>
                    @foreach ($dirpmtoliara as $dptoliara)
                        <p class="agency-region__office">{{ $dptoliara->lieu }} <span>{{ $dptoliara->contact }}</span></p>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection