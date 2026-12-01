@extends('layouts.client')


@section('content')
<div class="pt-4 mb-4"><h2 style="text-align: center;">PLAN D'ACHEMINEMENT</h2></div>
    <div class="row pt-4 mb-4 border rounded" style="background-color: whitesmoke;">
        <div class="d-flex justify-content-center">
                <div class="col-sm-6">
                    <div class=" mb-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white;">Agence de départ</h4>
                    </div>
                    <div class="pt-2" style="border-radius: 6px;">
                        <h5 style="text-align: center;">Ivandry - Antananarivo</h5>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-2 mx-2" style="background-color: #184d7a; border-radius: 6px;">
                        <h4 class="p-2" style="text-align: center; color: white; ">Agence de déstination</h4>
                    </div>
                    <div class="pt-2 mx-2 p-3" style=" border-radius: 6px;">
                        <h5 style="text-align: center; ">Mahabibo - Mahajanga</h5>
                    </div>
                </div>
        </div>
    </div>
    {{-- <div class="space" style="height: 3rem;"></div> --}}
    <hr>

    <div class="row border rounded p-4" style="background-color: whitesmoke;">
        <div class="col-sm-4" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center;">Date de dépôt</h4>
            </div>
            <div class="pt-4" style=" border-radius: 6px; border-bottom: solid; border-color: rgb(121, 121, 121);">
                <h5 style="text-align: center;">Lundi 20 octobre</h5>
            </div>
        </div>
        
        <div class="col-sm-4" style="border-right: solid; border-color: grey;">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center;">Date de départ</h4>
                
            </div>
            <div class="pt-4" style=" border-radius: 6px; border-bottom: solid; border-color: rgb(121, 121, 121);">
                <h5 style="text-align: center;">Mardi 20 septembre</h5>
            </div>
        </div>

        <div class="col-sm-4">
            <div style="background-color: whitesmoke;">
                <h4 style="text-align: center; ;">Date de livraison</h4>
                
            </div>
            <div class="pt-4" style=" border-radius: 6px; border-bottom: solid; border-color: rgb(121, 121, 121);">
                <h5 style="text-align: center;">Mecredi 20 novembre</h5>
            </div>
        </div>
    </div>
    <div class="row pt-4 d-flex justify-content-center">
        <div class="col-sm-6 d-flex justify-content-center">
            <button class="btn btn-success">VOIR PLUS D'INFO</button>
        </div>
    </div>
@endsection