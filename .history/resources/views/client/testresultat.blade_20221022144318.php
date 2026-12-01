@extends('layouts.client')


@section('content')
<div class="pt-4"></div>
    <div class="row pt-4">
        <div class="d-flex justify-content-center">
                <div class="col-sm-4">
                    <div class=" border rounded">
                        <h4 style="text-align: center;">type du courrier</h4>
                    </div>
                    <h5>Lettre ordinaire</h5>
                </div>
                <div class="col-sm-4">
                    <h4>Agence de départ</h4>
                    <h5>Tsaralalana - Antananarivo</h5>
                </div>
                <div class="col-sm-4">
                    <h4>Agence de déstination</h4>
                    <h5>Mahabibo - Mahajanga</h5>
                </div>
        </div>
    </div>
    <div class="pt-4"></div>
    <div class="row">
        <div class="col-sm-4">
            <div class=" border rounded">
                <h4 style="text-align: center;">Date de dépôt</h4>
            </div>
            
            <h5>Lundi 20 octobre</h5>
        </div>
        
        <div class="col-sm-4">
            <div class=" border rounded">
                <h4 style="text-align: center;">Date de départ</h4>
            </div>
        </div>

        <div class="col-sm-4">
            <div class=" border rounded">
                <h4 style="text-align: center;">Date de livraison</h4>
            </div>
        </div>
    </div>
@endsection