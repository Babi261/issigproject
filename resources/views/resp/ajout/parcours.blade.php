@extends('layouts.resp')

@section('content')

<div class="container mt-4 border p-3 rounded">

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

              @if (Session::has('message'))
              <div class="alert alert-success">
                {{Session::get('message')}}
              </div>
              @endif
    <form action="{{ route('parcours.store') }}" method="post">
      @csrf
      <header class="admin-page-heading">
        <p class="admin-page-heading__eyebrow">Données de transport</p>
        <h1>Créer un parcours</h1>
        <p>Indiquez les agences de départ et d’arrivée, puis l’ordre des étapes.</p>
      </header>
    <section class="admin-form-section">
      <h2 class="admin-form-section__title">Agences du parcours</h2>
    <div class="row g-3 pt-3">
      <div class="col-12 col-md-6"><label class="form-label">Agence de dépôt : </label>
        <select class="form-select" id="from-location" name="agencedep" aria-label="Floating label select example">
          <option disabled selected>Départ</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12 col-md-6"><label class="form-label">Agence de déstination : </label>
        <select class="form-select" id="to-location" name="agencedes" aria-label="Floating label select example">
          <option disabled selected>Déstination</option>
          @foreach ($agences as $agence)
          <option value="{{$agence->lieu}}">{{$agence->lieu}} - {{$agence->dirpm}}</option>
          @endforeach
        </select>
      </div>
    </div>
    </section>
    <section class="admin-form-section">
    <h2 class="admin-form-section__title">Étapes intermédiaires</h2>
    <div class="input_fields_wrap">
      <div class="input-group mb-3">
        <input type="text" class="form-control" name="transit[]" placeholder="Entrer un lieu" required>
      </div>
      <button class="add_field_button btn btn-outline-primary" type="button">Ajouter une étape</button>
    </div>
    </section>
    <div class="d-flex justify-content-end pt-3">
      <button type="submit" class="btn btn-primary">Enregistrer le parcours</button>
    </div>
    </form>

    <script>
      document.querySelectorAll('.input_fields_wrap').forEach(function (wrapper) {
        var maxFields = 25;
        var count = wrapper.querySelectorAll('input[name="transit[]"]').length;
        var addButton = wrapper.querySelector('.add_field_button');

        addButton.addEventListener('click', function () {
          if (count >= maxFields) {
            return;
          }

          var row = document.createElement('div');
          row.className = 'input-group mb-3';
          row.innerHTML = '<input type="text" name="transit[]" class="form-control" placeholder="Entrer lieu" required><button class="btn btn-outline-danger remove_field mx-2" type="button" aria-label="Supprimer cette étape">Retirer</button>';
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

@endsection