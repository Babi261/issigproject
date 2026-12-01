@extends('layouts.modification')

@section('content')
<link rel="stylesheet" href="css/virtual-select.min.css">
<link rel="stylesheet" href="css/multipleform.css">
<div class=" table-responsive pt-4">
  <h4>Agences</h4>
    @if (Session::has('status'))
      <div class="alert alert-success">
        {{Session::get('status')}}
      </div>
    @endif
    <div class="pt-2"></div>
    <table class="table table-bordered">
        <thead class="">
          <tr>
            <th scope="col">Agence de départ</th>
            <th scope="col">Agence de déstination</th>
            <th scope="col">trajet</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($parcours as $parcour)
          <tr>
            <td>{{$parcour->agencedep->lieu}}</td>
            <td>{{$parcour->agencedes->lieu}}</td>
            @php
                $lieuparcours = json_decode($parcour->trajet)
            @endphp
            <td>
                @foreach ($lieuparcours as $lp)
                <ul><li>{{$lp}}</li></ul>
                @endforeach
            </td>
            
            <td>
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$parcour->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($parcours as $parcour)

 @php
 $moyentrans = json_decode($parcour->trajet)
@endphp
 <div class="modal fade" id="editId-{{$parcour->id}}">
  <div class="modal-dialog" style="max-width: 80% !important;">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              {{-- <h5>Modifier agence : {{$agence->lieu}}</h5> --}}
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">
        <div class="container mt-4">
            <script src="js/jquery.min.js"></script>
            <form action="{{ route('parcours.store') }}" method="post">
              @csrf
              <h1>Parcours</h1>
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

        
          


          </div>

          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach
            <script src="js/virtual-select.min.js"></script>
          <script>
            VirtualSelect.init({ 
          ele: '#multipleSelect' 
                              });
          </script>
@endsection