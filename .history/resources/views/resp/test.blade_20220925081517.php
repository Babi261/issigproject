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
            @php
                $par = json_decode($parcour->trajet)
            @endphp
            <h4>{{$parc}}</h4>
        @endforeach
    </div>
</body>
</html>