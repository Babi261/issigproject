    // default map layer
    let map = L.map('map', {
        layers: MQ.mapLayer(),
        center: [-18.933333, 47.516667],
        zoom: 7
    });

    
    // L.marker([50.5, 30.5]).addTo(map);

    var icones = L.icon({
        iconUrl: "img/logo.png",
        iconSize: [40, 40],
        iconAnchor: [10, 29],
        popupAnchor: [0, -29]
      });

    //   maka lat long
    //   var latitude = document.getElementById('lat').value;
    //   var longitude = document.getElementById('long').value;
    //   var toerana = document.getElementById('lieux').value;
  
      //avadika tableau
    //   var lat_tableau = latitude.split(','); 
    //   var long_tableau = longitude.split(','); 
    //   var toerana_tableau = toerana.split(','); 

    
    //     for (var i = 0; i < lat_tableau.length; i++) {
    //         var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map).bindPopup(toerana_tableau[i] + "<br> testttt");
    //       }    
      

    //   map.addLayer(markers);

    function runDirection(start, end) {
        
        // recreating new map layer after removal
        map = L.map('map', {
            layers: MQ.mapLayer(),
            center: [-18.933333, 47.516667],
            zoom: 7
        });
        
        var dir = MQ.routing.directions();

        dir.route({
            locations: [
                { latLng: { lat: latstart, lng:  longstart } },
                { latLng: { lat:  latdestination, lng:  longdestination } }
            ]
        });

        CustomRouteLayer = MQ.Routing.RouteLayer.extend({     
            createStartMarker: (location) => {
                var custom_icon;
                var marker;

                custom_icon = L.icon({
                    iconUrl: 'img/red.png',
                    iconSize: [20, 29],
                    iconAnchor: [10, 29],
                    popupAnchor: [0, -29]
                });

                marker = L.marker(location.latLng, {icon: custom_icon}).addTo(map);
                return marker;
            },

            createEndMarker: (location) => {
                var custom_icon;
                var marker;

                custom_icon = L.icon({
                    iconUrl: 'img/blue.png',
                    iconSize: [20, 29],
                    iconAnchor: [10, 29],
                    popupAnchor: [0, -29]
                });

                marker = L.marker(location.latLng, {icon: custom_icon}).addTo(map);

                return marker;
            }
        });
        
        map.addLayer(new CustomRouteLayer({
            directions: dir,
            fitBounds: true
        }));  
    }


    // function that runs when form submitted
    function submitForm(event) {

        event.preventDefault();

        // delete current map layer
        map.remove();

        // getting form data
        // start = document.getElementById("start").value;
        // start = "Tsaralalàna";
        
        latstart = document.getElementById("latstart").value;
        longstart = document.getElementById("longstart").value;

        latdestination = document.getElementById("latdestination").value;
        longdestination = document.getElementById("longdestination").value;



        // start = { latLng: { lat: latstart, lng:  longstart } };
        // end = "Mahajanga";
        // end = { latLng: { lat:  latdestination, lng:  longdestination } };



        // run directions function
        runDirection(start, end);

        // for (var i = 0; i < lat_tableau.length; i++) {
        //     var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map);
        // }
        document.getElementById("form").reset();
    }

    // asign the form to form variable
    const form = document.getElementById('form');

    // call the submitForm() function when submitting the form
    form.addEventListener('submit', submitForm);



    


    
    
    
    
    
    