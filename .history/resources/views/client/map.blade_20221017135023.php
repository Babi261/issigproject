@extends('layouts.client')

@section('content')
    <input type="hidden" id="lat" value="{{$latitude}}">
    <input type="hidden" id="long" value="{{$longitude}}">
    <input type="hidden" id="contact" value="{{$contact}}">
    <input type="hidden" id="lieux" value="{{$lieux}}">
    <div class="container">
        
        <h3 style="text-align: center; font-family: Roboto;">LISTE DES AGENCES PAOSITRA MALAGASY</h3>
        <p>Département d’Exploitation et Inspection : Service Inspection, Service Production.
            Département Administration et Financier : Service Comptable, Service Affaires Générales.
            Un assistant informatique : pour les DIRPM autre que TANA
            Délimitation territoriale
            DIRPM : sous la coupe directe de la Direction Générale.
            Il existe six (6) DIRPM (ANTANANARIVO – TULEAR – FIANARANTSOA – MAJUNGA – DIEGO – TOAMASINA)</p>
        <div id="map"></div>
    </div>
@endsection