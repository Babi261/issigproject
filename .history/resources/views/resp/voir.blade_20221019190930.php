@extends('layouts.resp')

@section('content')

<script>
    $('#from-location').on('change', function() {
        let fromValue = $('#from-location').val();
        let options = $('#to-location option').show();
        if( $(this).val() !== '' ){
            options.siblings('option[value="' + fromValue + '"]').hide()
        }
        });

    $('#to-location').on('change', function() {
            let toValue = $('#to-location').val();
            let options = $('#from-location option').show();
            if( $(this).val() !== '' ){
                options.siblings('option[value="' + toValue + '"]').hide()
            }
        });
    </script>

    
<div class="container mt-4 border p-3 rounded">
<form action="{{route('affichage.plan')}}" method="post">
                @if ($errors->any())
                        
                <div class="alert alert-danger">
            {{-- @foreach ($errors->all() as $error) --}}
                Veuillez remplir les champs.
            {{-- @endforeach --}}
                </div>
                @endif
    @csrf
    {{-- <h1>Voir Plan d'acheminement</h1> --}}
<div class="row pt-4">
    <h2 style="font-family: Roboto;">Voir Plan d'acheminement</h2>
    <div class="col-sm-4 pt-3"><label class="form-label">Type courrier : </label>
        <select class="form-select" id="floatingSelect" name="typecourrier" aria-label="Floating label select example">
            <option value="lettreRapida">Lettre Rapida</option>
            <option value="colis">Colis</option>
            <option value="lettreOrdinaire">Lettre Ordinaire</option>
            <option value="lettreRecommande">Lettre Recommandé</option>
            <option value="autreObjet">Autre Objet</option>
            <option value="sps">SPS</option>
          </select>
    </div>
    <div class="col-sm-4 pt-3"><label class="form-label">Agence de dépot : </label>
        <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
            <option disabled selected>départ</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
    <div class="col-sm-4 pt-3"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
            <option disabled selected value>déstination</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
</div>

<div class="row">
    <div class="col-sm-4 pt-3">
        <label class="form-label">Date de dépot :</label>
        <input type="date" class="form-control" name="datedep">
    </div>
    <div class="col-sm-4"></div>
    <div class="col-sm-4 pt-3">
        <button class="btn mt-4" type="submit" style="background-color: #004387; float: right; color: whitesmoke;">Afficher</button>
    </div>
    </form>
</div>
</div>
@endsection