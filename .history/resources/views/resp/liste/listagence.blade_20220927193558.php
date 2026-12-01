@extends('layouts.resp')

@section('content')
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

      </tr>
    </thead>
    <tbody>
        @foreach ($envois as $envoi)
      <tr>
        <th scope="row">{{$envoi->reference}}</th>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>{{$e
        </td>
        
      </tr>
      @endforeach
    </tbody>
</table>

@endsection