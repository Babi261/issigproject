@foreach ($courriers as $courrier)
    <h1>{{ $courrier->type}}</h1>*
    <h1>{{ $courrier->description}}</h1>
@endforeach
