let map = L.map('map', {
    layers: MQ.mapLayer(),
    center: [-18.933333, 47.516667],
    zoom: 7
});


L.Routing.control({
    waypoints: [
      L.latLng(-18.933333, 47.516667),
      L.latLng(-15.71427, 46.33934)
    ]
  }).addTo(map);