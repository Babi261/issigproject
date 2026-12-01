@extends('layouts.client')

@section('content')
    <input type="hidden" id="lat" value="{{$latitude}}">
    <input type="hidden" id="long" value="{{$longitude}}">
    <input type="hidden" id="contact" value="{{$contact}}">
    <input type="hidden" id="lieux" value="{{$lieux}}">
    <div class="container">
        <div id="clientmap"></div>
    </div>
@endsection