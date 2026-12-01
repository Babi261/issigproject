    var map = L.map('map').setView([-18.933333, 47.516667], 7);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);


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

      var latstart = document.getElementById("latstart").value;
      var longstart = document.getElementById("longstart").value;

      var latend = document.getElementById("latend").value;
      var longend = document.getElementById("longend").value;


      L.Routing.control({
        waypoints: [
        L.latLng(latstart, longstart),
        L.latLng(latend, longend)
        ],

        createMarker: function() { return null; }

    }).addTo(map);

    console.log('Total distance is ' + summary.totalDistance / 1000 + ' km and total time is ' + Math.round(summary.totalTime % 3600 / 60) + ' minutes');

  //   routeControl.on('routesfound', function(e) {
  //     var routes = e.routes;
  //     var summary = routes[0].summary;
  //     // alert distance and time in km and minutes
  //     console.log('Total distance is ' + summary.totalDistance / 1000 + ' km and total time is ' + Math.round(summary.totalTime % 3600 / 60) + ' minutes');
  //  });


    // L.marker([50.5, 30.5]).addTo(map)