function voir01() {
    var x = document.getElementById("more01");
    var y = document.getElementById("voirplus");

    if (x.style.display === "none") {
        x.style.display = "block";
        y.textContent = 'VOIR MOINS';
        
        var map = L.map('map').setView([-18.933333, 47.516667], 7);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ' PAOSITRA MALAGASY'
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
      
            // router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            profile: 'car',
            // enableHighAccuracy: true,
            // maxAge: 0,
            // timeout: 5000,
            // polylinePrecision: 6,
            // waypointMode: 'snap',
            // show: false,
            // timeout: 5000,
            showAlternatives: true,
            // router: new L.Routing.GraphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            
            lineOptions: {
              styles: [{color: 'blue', opacity: 0.7, weight: 4}]
           },
            language : 'fr',
            routeWhileDragging: true,
            autoRoute: true,
            // collapsible: true,
            createMarker: function() { return null; },
            // draggableWaypoints: false,
            addWaypoints: false
    
        }).addTo(map);
    
        // L.marker([50.5, 30.5]).addTo(map)
    } else {
        x.style.display = "none";
        y.textContent = 'VOIR PLUS';
    }
}

function voir02() {
    var ax = document.getElementById("more02");
    var ay = document.getElementById("voirplus02");

    if (ax.style.display === "none") {
        ax.style.display = "block";
        ay.textContent = 'MASQUER';

        var map = L.map('map').setView([-18.933333, 47.516667], 7);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ' PAOSITRA MALAGASY'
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
      
            // router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            router: L.Routing.graphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            profile: 'car',
            // enableHighAccuracy: true,
            // maxAge: 0,
            // timeout: 5000,
            // polylinePrecision: 6,
            // waypointMode: 'snap',
            // show: false,
            // timeout: 5000,
            showAlternatives: true,
            // router: new L.Routing.GraphHopper('16614234-8507-4b79-bf5e-3acea276cea2'),
            
            lineOptions: {
              styles: [{color: 'blue', opacity: 0.7, weight: 4}]
           },
            language : 'fr',
            routeWhileDragging: true,
            autoRoute: true,
            // collapsible: true,
            createMarker: function() { return null; },
            // draggableWaypoints: false,
            addWaypoints: false
    
        }).addTo(map);
    
        // L.marker([50.5, 30.5]).addTo(map)
    } else {
        ax.style.display = "none";
        ay.textContent = 'VOIR SUR MAP';
    }
}
