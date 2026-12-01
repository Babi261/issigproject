<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>test</title>
</head>
<body>

    @foreach ($agences as $agence)
        <h1> {{ $agence->envois->id_ClientExp}}</h1>
    @endforeach

    @foreach ($envois as $envoi)




    <h1> {{$envoi->agences->lieu}} </h1>
    <h2>{{$envoi->courrier->type}}</h2>
    <h3>{{$envoi->courrier->client->nom}}</h3>


 
       
    @endforeach
</body>
</html>