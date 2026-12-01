<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>test</title>
</head>
<body>
    <div>
        @foreach ($parcours as $parcour)
            {{-- @php
                $trajets = json_decode($parcour->trajet);
            @endphp
            @foreach ($trajets as $trajet)
            <h4>{{$trajets}}</h4>
            @endforeach
            <h4>{{$trajets}}</h4> --}}
            <h1>{{ $parcour->trajet }}</h1>
        @endforeach
    </div>
</body>
</html>