@extends('layouts.resp')

@section('content')

<div class="container mt-4 border p-3 rounded">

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
    <script src="js/jquery.min.js"></script>
    <form action="{{ route('parcours.store') }}" method="post">
      @csrf
      <h2 style="font-family: Roboto;">Parcours</h2>
      <hr>
    <div class="row pt-4">
     <div class="col-sm-2"></div>
      <div class="col-sm-4"><label class="form-label">Agence de dépôt : </label>
        <select class="form-select" id="floatingSelect" name="agencedep" aria-label="Floating label select example">
          <option disabled selected>départ</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>
      <div class="col-sm-4"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="floatingSelect" name="agencedes" aria-label="Floating label select example">
          <option disabled selected>déstination</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>
      <div class="col-sm-2"></div>
      <div class="row pt-4">
        <div class="col-sm-4"></div>
        <div class="col-sm-4">
                <div class="input_fields_wrap">
                    <label class="form-label">Trajet : </label>
                    <div class="d-flex">
                    <input type="text" class="form-control mb-3" name="transit[]" placeholder="Entrer lieu">
                <button class="add_field_button btn btn-success mb-3 mx-1">+</button>
                    </div>    
                </div>
            
              
        </div>
        <div class="col-sm-4 pt-4">
          <button type="submit" class="btn btn-primary" style="float: right; background-color: #004286;">Ajouter</button>
        </div>
      </form>

    </div>
    
    <script type="text/javascript">
        $(document).ready(function() {
    var max_fields      = 25; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
    e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            $(wrapper).append("<div class='input-group mb-3'><input type='text' name='transit[]' class='form-control'><div class='input-group-append'><button class='btn btn-outline-danger remove_field mx-2' type='button'>x</button></div></div>"); //add input box
        }
    });
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').parent('div').remove(); x--;
        })
    });
    </script>

@endsection