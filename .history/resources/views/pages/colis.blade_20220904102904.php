@extends('layouts.base')
@section('content')
<body>
    <div class="container pt-5">
        <label for="" class="form-label">Entrer réference :</label>
        <div class="row">
            <div class="col md-8 py-à">
                <form action="">
                <input type="text" placeholder="Réf" name="search" class="form-control">
            </div>
            <div class="col md-4 px-0">
                <button type="submit" class="btn btn-primary">rechercher</button>
                </form>
            </div>

        </div>
    </div>
</body> 
@endsection

