@extends('layouts.modification')

@section('content')

<div class=" table-responsive pt-4">
    <table class="table table-bordered">
        <thead class="">
          <tr>
            <th scope="col">Lieu</th>
            <th scope="col">DIRPM</th>
            <th scope="col">CP</th>
            <th scope="col">Moyen</th>
            <th scope="col">Contact</th>
            <th scope="col">E-mail</th>
            <th scope="col">Fréquence (départ)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($agences as $agence)
          <tr>
            <td>{{$agence->lieu}}</td>
            <td>{{$agence->dirpm}}</td>
            <td>{{$agence->codepostal}}</td>

            @php
                $moyens = json_decode($agence->moyen)
            @endphp
            <td>
                @foreach ($moyens as $mt)
                <ul><li>{{$mt}}</li></ul>
                @endforeach
            </td>
            
            <td>{{$agence->contact}}</td>
            <td>{{$agence->email}}</td>
            <td>
              @if ($agence->frequence == 0)
              Tous les jours
              @endif
              @if ($agence->frequence == 1)
              Lundi
              @endif
              @if ($agence->frequence == 2)
              Mardi
              @endif
              @if ($agence->frequence == 3)
              Mercredi
              @endif
              @if ($agence->frequence == 4)
              Jeudi
              @endif
              @if ($agence->frequence == 5)
              Vendredi
              @endif
            </td>
            <td>
              <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$agence->id}}">Modifier</button></td>
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($agences as $agence)
 <div class="modal fade" id="editId-{{$agence->id}}">
  <div class="modal-dialog" style="max-width: 80% !important;">
      <div class="modal-content">
          <div class="modal-header" aria-labelledby="modal title">
              <h5>Modifier agence : {{$agence->lieu}}</h5>
              <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" aria-describedby="content">
           
            <link rel="stylesheet" href="css/virtual-select.min.css">
            <link rel="stylesheet" href="css/multipleform.css">
        <div class="container mt-4">
            <form action="{{ route('agence.store')}}" method="post">
              @csrf
              <h1>Agences</h1>
            <div class="row pt-4">
              
              <div class="col-sm-4"><label class="form-label">Lieu : </label><input type="text" class="form-control" name="lieu"></div>
        
        
              <div class="col-sm-3"><label class="form-label">Dirpm : </label>
                <select class="form-select" id="floatingSelect" name="dirpm" aria-label="Floating label select example">
                  <option value="Antananarivo">Antananarivo</option>
                  <option value="Mahajanga">Mahajanga</option>
                  <option value="Toamasina">Toamasina</option>
                  <option value="Antsiranana">Antsiranana</option>
                  <option value="Toliara">Toliara</option>
                  <option value="Fianarantsoa">Fianarantsoa</option>
                </select>
              </div>
              <div class="col-sm-3">
        
                  <label class="form-label">Moyen de transport : </label>
                <select multiple id="multipleSelect" name="moyen[]" placeholder="choisir transport" data-search="false" data-silent-initial-value-set="true">
                  <option value="Voiture (Paositra)">Voiture (Paositra)</option>
                  <option value="Voiture (taxi-brousse)">Voiture (taxi-brousse)</option>
                  <option value="Moto">Moto</option>
                  <option value="Maritime">Maritime</option>
                </select>
        
                {{-- <select multiple id="multipleSelect" name="test[]" placeholder="Native Select" data-search="false" data-silent-initial-value-set="true">
                  <option value="1" disabled>Option 1</option>
                  <option value="2">Option 2</option>
                  <option value="3" selected>Option 3</option>
                </select> --}}
              </div>
              
              <div class="col-sm-2"><label class="form-label">Code postal : </label><input type="text" class="form-control" name="codepostal"></div>
            </div>
            <div class="row pt-4">
        
              <div class="col-sm-4">
                <label class="form-label">Contact : </label>
                <input type="text" class="form-control" name="contact">
              </div>
        
              <div class="col-sm-4">
                <label class="form-label">E-mail : </label>
                <input type="text" class="form-control" name="email">
              </div>
        
              <div class="col-sm-4">
                <label class="form-label">Fréquence (départ) : </label>
                <select class="form-select" name="freq">
                  <option value="0">Tous les jours</option>
                  <option value="1">Lundi</option>
                  <option value="2">Mardi</option>
                  <option value="3">Mercredi</option>
                  <option value="4">Jeudi</option>
                  <option value="5">Vendredi</option>
                </select>
              </div>
        
            </div>
        
            <div class="row pt-4">
              <div class="col-sm-5">
                <div class="form-outline">
                  <label class="form-label" for="textAreaExample">Description :</label>
                  <textarea class="form-control" id="textAreaExample1" rows="5"></textarea>
                </div>
              </div>
        
              <div class="col-sm-7 pt-5">
                {{-- <div class="d-grid gap-2 col-6 mx-auto" style="width: 20%;"> --}}
                  <button class="btn mt-4" type="submit" style="margin-right: 0 !important; background-color: #004387; color: whitesmoke; float: right;" >Ajouter</button>
                {{-- </div> --}}
              </div>
        
            </div>
          
         
        </form>
          </div>
            <script src="js/virtual-select.min.js"></script>
          <script>
            VirtualSelect.init({ 
          ele: '#multipleSelect' 
                              });
          </script>
          </div>
          <div class="modal-footer">
              {{-- <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button> --}}
          </div>
          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach
<script>
  VirtualSelect.init({ 
ele: '#multipleSelect' 
                    });
</script>
@endsection