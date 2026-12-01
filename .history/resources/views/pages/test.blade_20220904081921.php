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
            <h1>{{$agence->envois->id_ClientExp}}</h1>
    @endforeach


</body>
</html>