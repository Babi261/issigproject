@extends('layouts.resp')

@section('content')

<div class=" table-responsive pt-4">
    <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th scope="col">Lieu</th>
            <th scope="col">DIRPM</th>
            <th scope="col">Code postal</th>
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
                {{$mt}},
                @endforeach
            </td>
            
            <td>{{$agence->contact}}</td>
            <td>{{$agence->email}}</td>
            <td>{{$agence->frequence}}</td>
            <td><a href="http://">voir</a></td>
          </tr>
          @endforeach
        </tbody>
    </table>
</div>


@endsection