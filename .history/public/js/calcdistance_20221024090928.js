var map = L.map('map');

L.tileLayer('http://tile.osm.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var routeControl = L.Routing.control({
  waypoints: [
    L.latLng(-18.933333, 47.516667),
    L.latLng(57.6792, 11.949)
  ]
}).addTo(map);

routeControl.on('routesfound', function(e) {
  var routes = e.routes;
  var summary = routes[0].summary;

  // alert time and distance in km and minutes
  alert('Total distance is ' + summary.totalDistance / 1000 + ' km and total time is ' + Math.round(summary.totalTime % 3600 / 60) + ' minutes');
});
