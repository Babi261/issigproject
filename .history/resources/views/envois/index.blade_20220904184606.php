<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <title>CRUD</title>
</head>
<body>
    <table class="table">
        <thead class="thead-dark">
          <tr>
            <th scope="col">Réference</th>
            <th scope="col">Type</th>
            <th scope="col">Expéditeur</th>
            <th scope="col">Destinataire</th>
            <th scope="col">Agence de dépot</th>
            <th scope="col">Agence de déstination</th>
            <th scope="col">Statut</th>
            <th scope="col">Date de dépot</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($envois as $envoi)
          <tr>
            <th scope="row">{{$envoi->reference}}</th>
            <td>{{$envoi->courrier->type}}</td>
            <td>{{$envoi->clientexp->nom}}</td>
            <td>{{$envoi->clientdes->nom}}</td>
            <td>{{$envoi->agencedep->lieu}}</td>
            <td>{{$envoi->agencedes->lieu}}</td>
            <td>{{$envoi->Statut}}</td>
            <td>{{$envoi->created_at}}</td>
          </tr>
          @endforeach


        </tbody>
    </table>
    </body>
</html>