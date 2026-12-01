

    // default map layer
    let map = L.map('map', {
        layers: MQ.mapLayer(),
        center: [-18.933333, 47.516667],
        zoom: 7
    });

    // var testmarqueurs = L.markerClusterGroup();
    // L.marker([50.5, 30.5]).addTo(map);


    var icones = L.icon({
        iconUrl: "img/logo.png",
        iconSize: [40, 40],
        iconAnchor: [10, 29],
        popupAnchor: [0, -29]
      });

    // var mark = new L.MarkerClusterGroup();
    // var testmarkers = L.markerClusterGroup();

    // var test1 = L.marker(new L.LatLng( -18.8791902, 47.5079055));
    // testmarkers.addLayer(test1);
    // map.addLayer(markers);

    var toerana = [
        ["Tsaralalàna <br> Ouvert 08h à 16h", -18.9045020, 47.521207],
        ["Ambohidratrimo <br> Ouvert 08h à 16h", -18.819031, 47.43396],
        ["Mahitsy <br> Ouvert 08h à 16h", -18.7467, 47.345],
        ["Ankazobe <br> Ouvert 08h à 16h", -18.31, 47.11],
        ["Ankazobe <br> Ouvert 08h à 16h", -18.31, 47.11],
        ["Mahatsinjo <br> Ouvert 08h à 16h", -17.7368,47.012],
        ["andriba <br> Ouvert 08h à 16h", -17.599477, 46.930157],
        ["Maevatanana <br> Ouvert 08h à 16h", -16.949612, 46.828178],
        ["Andranofasika <br> Ouvert 08h à 16h", -16.336409, 46.84479],
        ["Mahajanga <br> Ouvert 08h à 16h", -15.716667, 46.316667],

        ["Ambohimangakely <br> Ouvert 08h à 16h", -18.899774, 47.594712],
        ["Ambatolampikely <br> Ouvert 08h à 16h", -18.862904, 47.671289],
        ["Sambaina <br> Ouvert 08h à 16h", -18.892316, 47.781385],
        ["Manjakandriana <br> Ouvert 08h à 16h", -18.921046, 47.811326],
        // ["Anjiro", -18.883568, 47.977468],
        ["Moramanga <br> Ouvert 08h à 16h", -18.947148, 48.230437],
        ["Beforona <br> Ouvert 08h à 16h", -18.972039, 48.577519],
        ["Ranomafana Est <br> Ouvert 08h à 16h", -18.960916, 48.8442],
        ["Brickaville <br> Ouvert 08h à 16h", -18.820865, 49.069432],
        ["Toamasina <br> Ouvert 08h à 16h", -18.144281, 49.395784],

        ["Behenjy <br> Ouvert 08h à 16h", -19.208486, 47.487085],
        ["Ambatolampy <br> Ouvert 08h à 16h", -19.385832, 47.427147],
        ["Ambohimandroso <br> Ouvert 08h à 16h", -19.523211, 47.431997],
        ["Antanifotsy <br> Ouvert 08h à 16h", -19.660959, 47.32415],
        ["Antsirabe <br> Ouvert 08h à 16h", -19.871414, 47.034686],
        ["Ilaka centre <br> Ouvert 08h à 16h", -20.326757, 47.140053],
        ["Ambositra <br> Ouvert 08h à 16h", -20.531733, 47.243572],
        ["Vohiposa <br> Ouvert 08h à 16h", -20.993989, 47.161728],
        ["Fianarantsoa <br> Ouvert 08h à 16h", -21.456446, 47.085155],
        ["Andranovorivato <br> Ouvert 08h à 16h", -21.631235, 46.988184],
        ["Ambalavao <br> Ouvert 08h à 16h", -21.832005, 46.937483],
        ["Ihosy <br> Ouvert 08h à 16h", -22.40383, 46.129988],
        ["Ranohira <br> Ouvert 08h à 16h", -22.55749, 45.413945],
        ["Manombo sud <br> Ouvert 08h à 16h", -22.771573, 45.106713],
        ["Toliara <br> Ouvert 08h à 16h", -23.357914, 43.669169]

      ];

    //   var markers = L.markerClusterGroup();
      for (var i = 0; i < toerana.length; i++) {
        var marqueur = new L.marker([toerana[i][1], toerana[i][2]], {icon: icones}).bindPopup(toerana[i][0]).addTo(map);
        // mark.addLayer(marqueurs);
        // markers.addLayer(L.marker(getRandomLatLng(map)));

      }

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
                start,
                end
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
        start = document.getElementById("start").value;
        end = document.getElementById("destination").value;



        // run directions function
        runDirection(start, end);
                //manisy marker

                var toerana = [
                    
                    ["Tsaralalàna <br> Ouvert 08h à 16h", -18.9045020, 47.521207],
                    ["Ambohidratrimo <br> Ouvert 08h à 16h", -18.819031, 47.43396],
                    ["Mahitsy <br> Ouvert 08h à 16h", -18.7467, 47.345],
                    ["Ankazobe <br> Ouvert 08h à 16h", -18.31, 47.11],
                    ["Ankazobe <br> Ouvert 08h à 16h", -18.31, 47.11],
                    ["Mahatsinjo <br> Ouvert 08h à 16h", -17.7368,47.012],
                    ["andriba <br> Ouvert 08h à 16h", -17.599477, 46.930157],
                    ["Maevatanana <br> Ouvert 08h à 16h", -16.949612, 46.828178],
                    ["Andranofasika <br> Ouvert 08h à 16h", -16.336409, 46.84479],
                    ["Mahajanga <br> Ouvert 08h à 16h", -15.716667, 46.316667],
            
                    ["Ambohimangakely <br> Ouvert 08h à 16h", -18.899774, 47.594712],
                    ["Ambatolampikely <br> Ouvert 08h à 16h", -18.862904, 47.671289],
                    ["Sambaina <br> Ouvert 08h à 16h", -18.892316, 47.781385],
                    ["Manjakandriana <br> Ouvert 08h à 16h", -18.921046, 47.811326],
                    // ["Anjiro", -18.883568, 47.977468],
                    ["Moramanga <br> Ouvert 08h à 16h", -18.947148, 48.230437],
                    ["Beforona <br> Ouvert 08h à 16h", -18.972039, 48.577519],
                    ["Ranomafana Est <br> Ouvert 08h à 16h", -18.960916, 48.8442],
                    ["Brickaville <br> Ouvert 08h à 16h", -18.820865, 49.069432],
                    ["Toamasina <br> Ouvert 08h à 16h", -18.144281, 49.395784],


                    ["Behenjy <br> Ouvert 08h à 16h", -19.208486, 47.487085],
                    ["Ambatolampy <br> Ouvert 08h à 16h", -19.385832, 47.427147],
                    ["Ambohimandroso <br> Ouvert 08h à 16h", -19.523211, 47.431997],
                    ["Antanifotsy <br> Ouvert 08h à 16h", -19.660959, 47.32415],
                    ["Antsirabe <br> Ouvert 08h à 16h", -19.871414, 47.034686],
                    ["Ilaka centre <br> Ouvert 08h à 16h", -20.326757, 47.140053],
                    ["Ambositra <br> Ouvert 08h à 16h", -20.531733, 47.243572],
                    ["Vohiposa <br> Ouvert 08h à 16h", -20.993989, 47.161728],
                    ["Fianarantsoa <br> Ouvert 08h à 16h", -21.456446, 47.085155],
                    ["Andranovorivato <br> Ouvert 08h à 16h", -21.631235, 46.988184],
                    ["Ambalavao <br> Ouvert 08h à 16h", -21.832005, 46.937483],
                    ["Ihosy <br> Ouvert 08h à 16h", -22.40383, 46.129988],
                    ["Ranohira <br> Ouvert 08h à 16h", -22.55749, 45.413945],
                    ["Manombo sud <br> Ouvert 08h à 16h", -22.771573, 45.106713],
                    ["Toliara <br> Ouvert 08h à 16h", -23.357914, 43.669169]

            
                  ];
                
                  for (var i = 0; i < toerana.length; i++) {
                    marqueurs = new L.marker([toerana[i][1], toerana[i][2]], {icon: icones}).bindPopup(toerana[i][0]).addTo(map);
                  }


        document.getElementById("form").reset();
    }

    // asign the form to form variable
    const form = document.getElementById('form');

    // call the submitForm() function when submitting the form
    form.addEventListener('submit', submitForm);



    


    
    
    
    
    
    