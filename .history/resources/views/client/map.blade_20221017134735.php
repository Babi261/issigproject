@extends('layouts.client')

@section('content')
    <input type="hidden" id="lat" value="{{$latitude}}">
    <input type="hidden" id="long" value="{{$longitude}}">
    <input type="hidden" id="contact" value="{{$contact}}">
    <input type="hidden" id="lieux" value="{{$lieux}}">
    <div class="container">
        
        <h3 style="text-align: center; font-family: Roboto;">LISTE DES AGENCES PAOSITRA MALAGASY</h3>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae, officiis aspernatur magnam rerum iste ex optio. Asperiores, ducimus, autem numquam quidem natus ut, veniam nemo quis reiciendis ad praesentium laborum.
        Aspernatur expedita quasi repudiandae beatae nostrum doloremque, reiciendis sint voluptas ducimus provident laboriosam aliquam, veritatis ad dignissimos cupiditate soluta. Ea saepe nesciunt ratione doloremque, officia pariatur dolor nobis provident magni?
        Tenetur velit animi natus, aliquid est, consectetur quo dicta error cupiditate sint harum neque molestias nobis nesciunt. Accusamus possimus nobis veniam id, pariatur, maiores voluptatibus obcaecati cum modi animi dolores?
        Quibusdam deserunt numquam nobis facere minima, assumenda sunt accusantium, distinctio voluptate optio deleniti dolor dolores. Sapiente labore debitis, dolorem adipisci quis modi porro quasi minus expedita excepturi ab quos velit.</p>
        <div id="map"></div>
    </div>
@endsection