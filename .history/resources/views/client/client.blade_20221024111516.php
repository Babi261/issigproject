@extends('layouts.client')
@section('content')
    
    <div class="container border p-3 rounded" style="margin-top: 7%; box-shadow: 0 4px 6px 0 rgba(0, 0, 0, 0.2), 0 4px 10px 0 rgba(0, 0, 0, 0.19);">
        @if ($errors->any())
                        
        <div class="alert alert-danger">
    {{-- @foreach ($errors->all() as $error) --}}
        Veuillez remplir les champs.
    {{-- @endforeach --}}
        </div>
        @endif

        <form action="{{route('affichage.resultat')}}" method="post">
            @csrf
            {{-- <h1>Voir Plan d'acheminement</h1> --}}
        <div class="row pt-4">
            <h2 style="font-family: Poppins, sans-serif; text-align: center; color: #444444."> <b>VOIR PLAN D'ACHEMINEMENT</b></h2>
            <hr>
            <div class="d-flex justify-content-center" id="agence">
            <div class="col-sm-4 pt-3"><label class="form-label" style="font-family: Montserrat, sans-serif; font-size: 20px;">Type de courrier  </label>
                <select class="form-select" id="floatingSelect" name="typecourrier" aria-label="Floating label select example">
                    <option disabled selected>Choisir type</option>
                    <option value="lettreRapida">Lettre Rapida</option>
                    <option value="colis">Colis</option>
                    <option value="lettreOrdinaire">Lettre Ordinaire</option>
                    <option value="lettreRecommande">Lettre Recommandé</option>
                    <option value="autreObjet">Autre Objet</option>
                    <option value="sps">SPS</option>
                  </select>
            </div>
            <div class="col-sm-4 pt-3" id="modephone">
                <label class="form-label" style="font-family: Montserrat, sans-serif; font-size: 20px;">Date de dépôt </label>
                <input type="date" class="form-control" name="datedep">
            </div>
            </div>
            
        </div>
        <div class="row pt-3">
            <div class="d-flex justify-content-center" id="agence">
            <div class="col-sm-4 pt-3"><label class="form-label" style="font-family: Montserrat, sans-serif; font-size: 20px;">Agence de dépôt  </label>
                <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
                    <option disabled selected>Départ</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
            </div>
            <div class="col-sm-4 pt-3" id="modephone"><label class="form-label" style="font-family: Montserrat, sans-serif; font-size: 20px;">Agence de déstination  </label>
                <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
                    <option disabled selected value>Déstination</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
            </div>
        </div>
        </div>
        
        <div class="row mb-2">

            {{-- <div class="col-sm-4 pt-3"> --}}
                <div class="d-flex justify-content-center">
                <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Afficher résultat</button>
                </div>
            {{-- </div> --}}
            </form>
        </div>
        </div>

@endsection