<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>test</title>
</head>
<body>
    @foreach ($agences as $item)
        
    @endforeach
    @foreach ($envois as $envoi)
    <h1>{{$envoi->id}}</h1>
    type : <h1>{{$envoi->courrier->type}}</h1>
    Nom exp : <h1>{{$envoi->clientexp->nom}}</h1>
    Nom des : <h1>{{$envoi->clientdes->nom}}</h1>
    Agence de dép : <h1>{{$envoi->agencedep->lieu}}</h1>
    transit : <h1>{{$envois->agencedep->locatransit->transit}}</h1>
    Agence de des : <h1>{{$envoi->agencedes->lieu}}</h1>
    Statut : <h1>{{$envoi->Statut}}</h1>
    Date de dep : <h1>{{$envoi->created_at}}</h1>
    <hr>
    @endforeach
</body>
</html>