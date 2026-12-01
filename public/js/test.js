let map = L.map('map', {
    layers: MQ.mapLayer(),
    center: [-18.933333, 47.516667],
    zoom: 6
});

var icones = L.icon({
    iconUrl: "img/logo.png",
    iconSize: [40, 40],
    iconAnchor: [10, 29],
    popupAnchor: [0, -29]
  });

    var latitude = document.getElementById('lat').value;
    var longitude = document.getElementById('long').value;
    var agcontact = document.getElementById('contact').value;
    var aglieux = document.getElementById('lieux').value;

    var lat_tableau = latitude.split(','); 
    var long_tableau = longitude.split(','); 
    var agcontact_tableau = agcontact.split(','); 
    var agencelieux_tableau = aglieux.split(',');


    for (var i = 0; i < lat_tableau.length; i++) {
        var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map).bindPopup("<b> Agence : </b>" + agencelieux_tableau[i] + "<br> <b> Contact : </b>" + agcontact_tableau[i] + " <br> <b> Horaire : </b> 08h à 16h");
      }    

    
    var test = L.Routing.control.setWaypoints({
        waypoints: [
            L.latLng(-18.933333, 47.516667),
            L.latLng(-15.7167, 46.3167)
        ]
    }).addTo(map);
