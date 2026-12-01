        // var latstart = document.getElementById("latstart").value;
        // var longstart = document.getElementById("longstart").value;

        //     console.log(latstart);
        // var latend = document.getElementById("latend").value;
        // var longend = document.getElementById("longend").value;
    
    // default map layer
    let map = L.map('map', {
        layers: MQ.mapLayer(),
        center: [-18.933333, 47.516667],
        zoom: 7
    });
    
    var icones = L.icon({
        iconUrl: "img/logo.png",
        iconSize: [40, 40],
        iconAnchor: [10, 29],
        popupAnchor: [0, -29]
      });

    function runDirection() {
        
        // recreating new map layer after removal
        map = L.map('map', {
            layers: MQ.mapLayer(),
            center: [-18.933333, 47.516667],
            zoom: 7
        });
        
        var dir = MQ.routing.directions();

        dir.route({
            locations: [
                { latLng: { lat: -18.904532, lng:  47.520774 } },
                { latLng: { lat: -15.719319, lng:  46.319085 } }
            ]
        });

        CustomRouteLayer = MQ.Routing.RouteLayer.extend({     
            createStartMarker: (location) => {
                var custom_icon;
                // var startmarker = document.getElementById("startmarker").value;
                
                var marker;

                custom_icon = L.icon({
                    iconUrl: 'img/red.png',
                    iconSize: [20, 29],
                    iconAnchor: [10, 29],
                    popupAnchor: [0, -29]
                });

                marker = L.marker([-18.904532, 47.520774], {icon: custom_icon}).addTo(map);
                return marker;
            },

            createEndMarker: (location) => {
                var custom_icon;
                var marker;
                // var endmarker = document.getElementById("endmarker").value;
                custom_icon = L.icon({
                    iconUrl: 'img/blue.png',
                    iconSize: [20, 29],
                    iconAnchor: [10, 29],
                    popupAnchor: [0, -29]
                });

                marker = L.marker([-15.719319, 46.319085], {icon: custom_icon}).addTo(map);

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
        // end = document.getElementById("destination").value;

        // run directions function
        // runDirection(start, end);
        runDirection();

        // for (var i = 0; i < lat_tableau.length; i++) {
        //     var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map);
        // }
        document.getElementById("form").reset();
    }

    // asign the form to form variable
    const form = document.getElementById('form');

    // call the submitForm() function when submitting the form
    form.addEventListener('submit', submitForm);



    


    
    
    
    
    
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