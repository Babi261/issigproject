@extends('layouts.client')
@section('content')
    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <title>PAOSITRA</title>
</head>
<body>
    <div class="container mt-5 border p-3 rounded">
        <form action="{{route('affichage.resultat')}}" method="post">
            @csrf
            {{-- <h1>Voir Plan d'acheminement</h1> --}}
        <div class="row pt-4">
            <h3 style="font-family: Roboto; text-align: center;" >VOIR PLAN D'ACHEMINEMENT</h3>
            <hr>
            <div class="d-flex justify-content-center">
            <div class="col-sm-4 pt-3"><label class="form-label">Type courrier : </label>
                <select class="form-select" id="floatingSelect" name="typecourrier" aria-label="Floating label select example">
                    <option disabled selected>choisir type</option>
                    <option value="lettreRapida">Lettre Rapida</option>
                    <option value="colis">Colis</option>
                    <option value="lettreOrdinaire">Lettre Ordinaire</option>
                    <option value="lettreRecommande">Lettre Recommandé</option>
                    <option value="autreObjet">Autre Objet</option>
                    <option value="sps">SPS</option>
                  </select>
            </div>
            <div class="col-sm-4 pt-3 mx-2">
                <label class="form-label">Date de dépot :</label>
                <input type="date" class="form-control" name="datedep">
            </div>
            </div>
            
        </div>


        <div class="row pt-3">
            <div class="d-flex justify-content-center">
            <div class="col-sm-4 pt-3"><label class="form-label">Dépot : </label>
                <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
                    <option disabled selected>départ</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
            </div>
            <div class="col-sm-4 pt-3 mx-2"><label class="form-label">Déstination : </label>
                <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
                    <option disabled selected value>déstination</option>
                    @foreach ($agences as $agence)
                    <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
                    @endforeach
                  </select>
            </div>
        </div>
        </div>
        
        <div class="row">

            {{-- <div class="col-sm-4 pt-3"> --}}
                <div class="d-flex justify-content-center">
                <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Afficher résultat</button>
                </div>
            {{-- </div> --}}
            </form>
        </div>
        </div>
</body>
</html>
@endsection