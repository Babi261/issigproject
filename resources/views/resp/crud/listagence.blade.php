@extends('layouts.modification')

@section('content')
<link rel="stylesheet" href="{{ asset('css/virtual-select.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/multipleform.css') }}">
<header class="admin-page-heading">
  <p class="admin-page-heading__eyebrow">Réseau Paositra</p>
  <h1>Agences</h1>
  <p>Consultez et mettez à jour les informations des bureaux du réseau.</p>
</header>
<div class=" table-responsive pt-4">
    @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        <p class="mb-1">Veuillez corriger les champs suivants :</p>
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if (Session::has('status'))
      <div class="alert alert-success">
        {{Session::get('status')}}
      </div>
    @endif
    <div class="pt-2"></div>
    <table class="table table-bordered">
        <thead class="">
          <tr>
            <th scope="col">Lieu</th>
            <th scope="col">DIRPM</th>
            <th scope="col">CP</th>
            <th scope="col">Moyen</th>
            <th scope="col">Contact</th>
            {{-- <th scope="col">E-mail</th> --}}
            <th scope="col">Fréquence</th>
            <th scope="col">Déscription</th>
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
                $moyens = json_decode($agence->moyen, true) ?? [];
            @endphp
            <td>
                @foreach ($moyens as $mt)
                <ul><li>{{$mt}}</li></ul>
                @endforeach
            </td>
            
            <td>{{$agence->contact}}</td>
            {{-- <td>{{$agence->email}}</td> --}}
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
            <td>{{$agence->description}}</td>
            <td>
              <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$agence->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($agences as $agence)

 @php
 $moyentrans = json_decode($agence->moyen, true) ?? [];
 $editingThisAgence = (string) old('id') === (string) $agence->id;
 $selectedMoyens = $editingThisAgence ? (array) old('moyen', $moyentrans) : $moyentrans;
 $selectedDirpm = $editingThisAgence ? old('dirpm', $agence->dirpm) : $agence->dirpm;
 $selectedFrequency = $editingThisAgence ? old('freq', $agence->frequence) : $agence->frequence;
@endphp
 <div class="modal fade" id="editId-{{$agence->id}}" tabindex="-1" aria-labelledby="agenceEditTitle-{{$agence->id}}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="agenceEditTitle-{{$agence->id}}">Modifier agence : {{$agence->lieu}}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
        <div>


          <form action="{{route('edit.agence')}}" method="post">
              @csrf
            <div class="row pt-4">
              
              <div class="col-sm-4"><label class="form-label">Lieu : </label>
                <input type="text" class="form-control" name="lieu" value="{{ $editingThisAgence ? old('lieu', $agence->lieu) : $agence->lieu }}" required></div>
        
        
              <div class="col-sm-3">
                <input type="hidden" name="id" value="{{$agence->id}}">
                <label class="form-label">Dirpm : </label>
                <select class="form-select" id="dirpm-{{$agence->id}}" name="dirpm" aria-label="DIRPM" required>
                  <option value="" disabled>Choisir DIRPM</option>
                  <option value="Antananarivo" {{ $selectedDirpm === 'Antananarivo' ? 'selected' : '' }}>Antananarivo</option>
                  <option value="Mahajanga" {{ $selectedDirpm === 'Mahajanga' ? 'selected' : '' }}>Mahajanga</option>
                  <option value="Toamasina" {{ $selectedDirpm === 'Toamasina' ? 'selected' : '' }}>Toamasina</option>
                  <option value="Antsiranana" {{ $selectedDirpm === 'Antsiranana' ? 'selected' : '' }}>Antsiranana</option>
                  <option value="Toliara" {{ $selectedDirpm === 'Toliara' ? 'selected' : '' }}>Toliara</option>
                  <option value="Fianarantsoa" {{ $selectedDirpm === 'Fianarantsoa' ? 'selected' : '' }}>Fianarantsoa</option>
                </select>
              </div>
              <div class="col-sm-3">
        
                  <label class="form-label">Moyen de transport : </label>
                <select multiple id="multipleSelect-{{$agence->id}}" data-virtual-select name="moyen[]" 
                placeholder="choisir transport"
                data-search="false" data-silent-initial-value-set="true">
                  <option value="Voiture (Paositra)" {{ in_array('Voiture (Paositra)', $selectedMoyens) ? 'selected' : '' }}>Voiture (Paositra)</option>
                  <option value="Voiture (taxi-brousse)" {{ in_array('Voiture (taxi-brousse)', $selectedMoyens) ? 'selected' : '' }}>Voiture (taxi-brousse)</option>
                  <option value="Moto" {{ in_array('Moto', $selectedMoyens) ? 'selected' : '' }}>Moto</option>
                  <option value="Maritime" {{ in_array('Maritime', $selectedMoyens) ? 'selected' : '' }}>Maritime</option>
                </select>
              </div>
              
              <div class="col-sm-2"><label class="form-label">Code postal : </label><input type="text" class="form-control" name="codepostal" value="{{ $editingThisAgence ? old('codepostal', $agence->codepostal) : $agence->codepostal }}" required></div>
            </div>
            <div class="row pt-4">
        
              <div class="col-sm-4">
                <label class="form-label">Contact : </label>
                <input type="text" class="form-control" name="contact" value="{{ $editingThisAgence ? old('contact', $agence->contact) : $agence->contact }}">
              </div>
        
              <div class="col-sm-4">
                <label class="form-label">E-mail : </label>
                <input type="email" class="form-control" name="email" value="{{ $editingThisAgence ? old('email', $agence->email) : $agence->email }}">
              </div>
        
              <div class="col-sm-4">
                <label class="form-label">Fréquence (départ) : </label>
                <select class="form-select" name="freq" required>
                  <option value="" disabled>Choisir départ</option>
                  <option value="0" {{ (int) $selectedFrequency === 0 ? 'selected' : '' }}>Tous les jours</option>
                  <option value="1" {{ (int) $selectedFrequency === 1 ? 'selected' : '' }}>Lundi</option>
                  <option value="2" {{ (int) $selectedFrequency === 2 ? 'selected' : '' }}>Mardi</option>
                  <option value="3" {{ (int) $selectedFrequency === 3 ? 'selected' : '' }}>Mercredi</option>
                  <option value="4" {{ (int) $selectedFrequency === 4 ? 'selected' : '' }}>Jeudi</option>
                  <option value="5" {{ (int) $selectedFrequency === 5 ? 'selected' : '' }}>Vendredi</option>
                </select>
              </div>
        
            </div>
        
            <div class="row pt-4">
              <div class="col-sm-5">
                <div class="form-outline">
                  <label class="form-label" for="description-{{$agence->id}}">Description :</label>
                  <textarea class="form-control" id="description-{{$agence->id}}" rows="5" name="description">{{ $editingThisAgence ? old('description', $agence->description) : $agence->description }}</textarea>
                </div>
              </div>
        
              <div class="col-sm-7 pt-5">
                  <button class="btn mt-5" type="submit" style="margin-right: 0 !important; background-color: #004387; color: whitesmoke; float: right;" >Appliquer</button> 
              </div>
        
            </div>
          
         
        </form>
          </div>


          </div>

          <!-- edit modal -->

      </div>
  </div>
</div>
@endforeach
@if ($errors->any() && old('id'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = document.getElementById('editId-' + @json(old('id')));
            if (modal && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        });
    </script>
@endif
            <script src="{{ asset('js/virtual-select.min.js') }}"></script>
          <script>
            document.querySelectorAll('[data-virtual-select]').forEach(function (select) {
                VirtualSelect.init({ ele: '#' + select.id });
            });
          </script>
@endsection