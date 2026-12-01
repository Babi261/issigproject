var map = L.map('map');

L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var routeControl = L.Routing.control({
  waypoints: [
    L.latLng(-18.933333, 47.516667),
    L.latLng(-15.7167,  46.3167)
  ]
}).addTo(map);

routeControl.on('routesfound', function(e) {
  var routes = e.routes;
  var summary = routes[0].summary;
  
  // alert time and distance in km and minutes
  alert('Distance : ' + summary.totalDistance / 1000 + ' km');
});
