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

        createMarker: function(waypoints, n ) {

        
        
          var startIcon = L.icon({
            iconUrl: 'img/logo.png',
            iconSize: [40, 40],
            iconAnchor: [10, 29],
            popupAnchor: [0, -29]
          });

          var DestinationIcon = L.icon({
            iconUrl: 'img/logo.png',
            iconSize: [40, 40],
            iconAnchor: [10, 29],
            popupAnchor: [0, -29]
          });


          var marqueurs = L.marker(waypoints.latLng, {
            draggable: true,
            bounceOnAdd: true,
            bounceOnAddOptions: {
              duration: 1000,
              height: 800,
              function () {
                (bindPopup(myPopup).openOn(map))
              }
            }
          })

        }

   
        
    
      

    }).addTo(map);


    // L.marker([50.5, 30.5]).addTo(map)