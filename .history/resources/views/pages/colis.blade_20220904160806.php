@extends('layouts.base')
@section('content')
<body>
    <div class="container py-0">
        <label for="" class="form-label">Entrer réference :</label>
        <form action="{{ route('courrier.search')}}" class="d-flex ">
            <div class="form-group">
                <input type="text" name="q" class="form-control" style="height: 50px;" placeholder="réf">
            </div>
            <button type="submit" class="btn btn-primary mx-1">Recherche</button>
        </form>
        
    </div>
</body> 
@endsection

