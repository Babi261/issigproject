    var map = L.map('map').setView([-18.933333, 47.516667], 7);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: ' PAOSITRA MALAGASY'
    }).addTo(map);


    var icones = L.icon({
        iconUrl: "/img/logo.png",
        iconSize: [35, 35],
        iconAnchor: [15, 45],
        popupAnchor: [0, -29]
      });


      var latitudeElement = document.getElementById('lat');
      var longitudeElement = document.getElementById('long');
      var contactElement = document.getElementById('contact');
      var locationsElement = document.getElementById('lieux');

      if (latitudeElement && longitudeElement && contactElement && locationsElement) {
        var latitude = latitudeElement.value.split(',');
        var longitude = longitudeElement.value.split(',');
        var contacts = contactElement.value.split(',');
        var locations = locationsElement.value.split(',');

        for (var i = 0; i < latitude.length; i++) {
          if (!latitude[i] || !longitude[i]) {
            continue;
          }

          new L.marker([latitude[i], longitude[i]], {icon: icones}).addTo(map).bindPopup(
            "<b>Agence :</b> " + locations[i] + "<br><b>Contact :</b> " + contacts[i] + "<br><b>Horaire :</b> 08h à 16h"
          );
        }
      }

      var latstartElement = document.getElementById("latstart");
      var longstartElement = document.getElementById("longstart");
      var latendElement = document.getElementById("latend");
      var longendElement = document.getElementById("longend");

      if (latstartElement && longstartElement && latendElement && longendElement) {
        L.Routing.control({
        waypoints: [
        L.latLng(latstartElement.value, longstartElement.value),
        L.latLng(latendElement.value, longendElement.value)
        ],
  
        router: L.Routing.graphHopper('', {
          serviceUrl: window.paositraRoutingEndpoint
        }),
        profile: 'car',
        // enableHighAccuracy: true,
        // maxAge: 0,
        // timeout: 5000,
        // polylinePrecision: 6,
        // waypointMode: 'snap',
        // show: false,
        // timeout: 5000,
        // opacity: -1,
        showAlternatives: !document.getElementById('mapmodal'),
        show: !document.getElementById('mapmodal'),

        lineOptions: {
          styles: [{color: 'blue', opacity: 0.6, weight: 4}]
       },
        language : 'fr',
        routeWhileDragging: true,
        autoRoute: true,
        // collapsible: true,
        createMarker: function() { return null; },
        
        // draggableWaypoints: false,
        addWaypoints: false

        }).addTo(map);
      }

    $('#mapmodal').on('shown.bs.modal', function() {
      map.invalidateSize();
      map.setView([-18.933333, 47.516667], 7);
    });

    // L.marker([50.5, 30.5]).addTo(map)