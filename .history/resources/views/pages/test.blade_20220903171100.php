<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>test</title>
</head>
<body>

    @foreach ($envois as $envoi)

    <h1>{{ $envoi->reference}}</h1>
    

        @foreach ($agences as $agence)
            {{$agence->dirpm}}
        @endforeach
       <h1>{{ $envoi->courrier->client->nom }}</h1>
    @endforeach
</body>
</html>