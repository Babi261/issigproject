@extends('layouts.modification')

@section('content')
<header class="admin-page-heading">
  <p class="admin-page-heading__eyebrow">Données de transport</p>
  <h1>Parcours</h1>
  <p>Consultez et modifiez l’ordre des étapes entre les agences.</p>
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
                $lieuparcours = json_decode($parcour->trajet, true) ?? [];
            @endphp
            <td>
                @foreach ($lieuparcours as $lp)
                <span class="badge text-bg-light">{{$lp}}</span>
                @endforeach
            </td>
            
            <td>
              <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editId-{{$parcour->id}}">Modifier</button>
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
</div>

 <!-- edit modal -->
 @foreach ($parcours as $parcour)
 @php
     $lieuparcours = json_decode($parcour->trajet, true) ?? [];
     $editingThisParcours = (string) old('id') === (string) $parcour->id;
 @endphp

 <div class="modal fade" id="editId-{{$parcour->id}}" tabindex="-1" aria-labelledby="parcoursEditTitle-{{$parcour->id}}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="parcoursEditTitle-{{$parcour->id}}">Modifier parcours : {{$parcour->agencedep->lieu}} - {{$parcour->agencedes->lieu}}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
        <div>
            <form action="{{ route('edit.parcours') }}" method="post">
              @csrf
              <input type="hidden" name="id" value="{{$parcour->id}}">
              <input type="hidden" name="agencedep" value="{{$parcour->agencedep->id}}">
              <input type="hidden" name="agencedes" value="{{$parcour->agencedes->id}}">
              <div class="row">
                <div class="col-12">
                        <div class="input_fields_wrap" data-max-fields="40">
                            <label class="form-label">Étapes du trajet</label>
                            @foreach ($lieuparcours as $index => $ltraj)
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="transit[]" placeholder="Nom de l’étape" value="{{ $editingThisParcours ? old('transit.' . $index, $ltraj) : $ltraj }}" required>
                                    @if ($index > 0)
                                        <button class="btn btn-outline-danger remove_field" type="button" aria-label="Supprimer cette étape">Retirer</button>
                                    @endif
                                </div>
                            @endforeach
                            <button class="add_field_button btn btn-outline-primary" type="button">Ajouter une étape</button>
                        </div>
                </div>
                <div class="col-12 d-flex justify-content-end pt-3">
                  <button type="submit" class="btn btn-primary">Appliquer</button>
                </div>
              </div>
              </form>
        
            </div>
            
            <script>
                document.querySelectorAll('.input_fields_wrap').forEach(function (wrapper) {
                    var maxFields = Number(wrapper.dataset.maxFields) || 40;
                    var count = wrapper.querySelectorAll('input[name="transit[]"]').length;
                    var addButton = wrapper.querySelector('.add_field_button');

                    addButton.addEventListener('click', function () {
                        if (count >= maxFields) {
                            return;
                        }

                        var row = document.createElement('div');
                        row.className = 'input-group mb-3';
                        row.innerHTML = '<input type="text" name="transit[]" class="form-control" placeholder="Nom de l’étape" required><button class="btn btn-outline-danger remove_field" type="button" aria-label="Supprimer cette étape">Retirer</button>';
                        wrapper.insertBefore(row, addButton);
                        count++;
                    });

                    wrapper.addEventListener('click', function (event) {
                        if (event.target.classList.contains('remove_field')) {
                            event.target.closest('.input-group').remove();
                            count--;
                        }
                    });
                });
            </script>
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
@endsection