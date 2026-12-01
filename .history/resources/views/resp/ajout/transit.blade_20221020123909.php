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
    <form action="{{ route('transit.store') }}" method="post">
      @csrf
      <h2 style="font-family: Roboto;">Transit</h2>
      <hr>
    <div class="row pt-3">
        <div class="col-sm-6">
          <label class="form-label">Agence de départ : </label>
          <div class="d-flex">
            <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
              <option disabled selected>départ</option>
              @foreach ($agences as $agence)
              <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
              @endforeach
            </select>
            <select class="form-select" id="floatingSelect" name="moyendep" aria-label="Floating label select example" style="width: 50%;">
              <option disabled selected value>Transport</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Taxi-brousse">Taxi-brousse</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
          </div>
        </div>


        {{-- <div class="col-sm-3"></div> --}}
      <div class="col-sm-6"><label class="form-label">Agence de déstination : </label>
            <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
              <option disabled selected>déstination</option>
              @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
               @endforeach
            </select>
      </div>
      

    </div>




    <div class="row pt-4">
        <div class="col-sm-6">
            <label class="form-label">Transit 1 : </label>
            <div class="d-flex">
            <input type="text" class="form-control" name="lieutransit1">

            {{-- <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
              <option disabled selected>Transit</option>
              @foreach ($agences as $agence)
            <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
               @endforeach
            </select> --}}

            <select class="form-select" id="floatingSelect" name="moyen1" aria-label="Floating label select example" style="width: 50%;">
              <option disabled selected value>Transport</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Taxi-brousse">Taxi-brousse</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
            </div>
        </div>
        <div class="col-sm-6">
            <label class="form-label">Transit 2 : </label>
            <div class="d-flex">
              <input type="text" class="form-control" name="lieutransit2">
              <select class="form-select " id="floatingSelect" name="moyen2" aria-label="Floating label select example" style="width: 50%;">
                <option disabled selected value>Transport</option>
                <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                <option value="Taxi-brousse">Taxi-brousse</option>
                <option value="Moto">Moto</option>
                <option value="Maritime">Maritime</option>
              </select> 
            </div>
        </div>
        <div class="col-sm-3"></div>
    </div>

    <div class="row pt-2">
      <div class="col-sm-6">
          <label class="form-label">Transit 3 : </label>
          <div class="d-flex">
          <input type="text" class="form-control" name="lieutransit3">
          <select class="form-select" id="floatingSelect" name="moyen3" aria-label="Floating label select example" style="width: 50%;" >
            <option disabled selected value>Transport</option>
            <option value="Voiture (Paositra)">Voiture (Paositra)</option>
            <option value="Taxi-brousse">Taxi-brousse</option>
            <option value="Moto">Moto</option>
            <option value="Maritime">Maritime</option>
          </select> 
          </div>
      </div>
      <div class="col-sm-6">
          <label class="form-label">Transit 4 : </label>
          <div class="d-flex">
            <input type="text" class="form-control" name="lieutransit4">
            <select class="form-select" id="floatingSelect" name="moyen4" aria-label="Floating label select example" style="width: 50%;">
              <option disabled selected value>Transport</option>
              <option value="Voiture (Paositra)">Voiture (Paositra)</option>
              <option value="Taxi-brousse">Taxi-brousse</option>
              <option value="Moto">Moto</option>
              <option value="Maritime">Maritime</option>
            </select> 
            </div>
      </div>
      <div class="col-sm-3"></div>
  </div>

  </div>
    <div class="d-grid gap-2 col-6 mx-auto  pt-4" style="width: 20%; ">
      <button class="btn mt-4" type="submit" style="background-color: #004387; color: whitesmoke;">Ajouter</button>
    </div>
  </form>
  
  </div>
@endsection

