@extends('layouts.resp')

@section('content')
    <div class="container mt-4 border p-4 rounded">
        @if ($errors->any())
            
        <div class="alert alert-danger">
      {{-- @foreach ($errors->all() as $error) --}}
          Veuillez remplir les champs.
      {{-- @endforeach --}}
        </div>
      
      @endif

      @if (Session::has('message'))
      <div class="alert alert-success">
        {{Session::get('message')}}
        {{Session::put('message')}}
      </div>
    @endif
    
<form action="{{ route('acheminement.store') }}" method="post">
    @csrf
    <h2 style="font-family: Roboto;">Acheminement</h2>
<div class="row pt-4">
    {{-- <div class="col-sm-4 pt-3">
        <label class="form-label">Type courrier : </label>
        <select class="form-select" id="floatingSelect" name="typecourrier" aria-label="Floating label select example">
            <option disabled selected value>Type</option>
            <option value="LettreRap">Lettre Rapida</option>
            <option value="Colis">Colis</option>
            <option value="LettreOrd">Lettre Ordinaire</option>
            <option value="LettreRe">Lettre Recommandé</option>
            <option value="AO">Autre Objet</option>
            <option value="SPS">SPS</option>
          </select>
    </div> --}}
    <div class="col-sm-6 pt-3"><label class="form-label">Agence de dépot : </label>
        <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
            <option disabled selected>départ</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
    <div class="col-sm-6 pt-3"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
            <option disabled selected>déstination</option>
            @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
            @endforeach
          </select>
    </div>
</div>

<div class="row">
    <div class="col-sm-4 pt-3">
    </div>
    <div class="col-sm-4"></div>
    <div class="col-sm-4 pt-3">
        <button class="btn mt-4" type="submit" style="background-color: #004387; float: right; color: whitesmoke;">Ajouter</button>
    </div>
    </form>
</div>
</div>
@endsection