@extends('layouts.client')

@section('content')
    <input type="hidden" id="lat" value="{{$latitude}}">
    <input type="hidden" id="long" value="{{$longitude}}">
    <input type="hidden" id="contact" value="{{$contact}}">
    <input type="hidden" id="lieux" value="{{$lieux}}">
    <div class="container">
        <div class="pt-4">
            <h4 style="text-align: center; font-family: Roboto;">LISTE DES AGENCES PAOSITRA MALAGASY</h4>
        </div>
        <p style="text-align: center;">Il existe six (6) DIRPM (ANTANANARIVO – TULEAR – FIANARANTSOA – MAJUNGA – DIEGO – TOAMASINA)</p>
        <div id="map"></div>
    </div>
@endsection