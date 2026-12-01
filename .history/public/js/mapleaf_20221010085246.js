
    
    
    
    // default map layer
    let map = L.map('map', {
        layers: MQ.mapLayer(),
        center: [-18.933333, 47.516667],
        zoom: 7
    });

  
                //manisy marker
                var toerana = [
                    ["Tsaralalàna", -18.9045020, 47.521207],
                    ["Ambohidratrimo", -18.47, 47.28],
                    ["Mahitsy", -18.7467, 47.345],
                    ["Ankazobe", 18.31, 47.11],
                    ["Ankazobe", 18.31, 47.11],
                    ["Mahatsinjo", 17.7368,47.012],
                    ["andriba", 17.599477, 46.930157],
                    ["Maevatanana", 16.949612, 46.828178],
                    ["Andranofasika", -16.336409, 46.84479]
                  ];
                
                  for (var i = 0; i < toerana.length; i++) {
                    marqueurs = new L.marker([toerana[i][1], toerana[i][2]]).bindPopup(toerana[i][0]).addTo(map);
                  }


        

          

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




        // L.marker([50.5, 30.5]).addTo(map);
        // getting form data
        start = document.getElementById("start").value;
        end = document.getElementById("destination").value;



    
        // run directions function
        runDirection(start, end);





        // manisy ilay markers
        // lieuparc = document.getElementById("lieuparcours").value;
        // const listeparcours = JSON.parse(lieuparc);

        // var v= Array(); 
        // for(let i= 0;i<listeparcours.length;i++){
        //      v.push(listeparcours[i]); 
        // }
        // console.log(v);

        // async function getLongitudeLatitude (toerana) {
        //     var toerana = 'Toamasina';
        //     var diprm = 'Antananarivo';
           
        //         const api_url = 'http://www.mapquestapi.com/geocoding/v1/address?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C&location='+toerana+','+dirpm+'';
        //         const response = await fetch (api_url);
        //         const data = await response.json();

        //         var latitude = data.results[0].locations[0].latLng.lat;
        //         var longitute = data.results[0].locations[0].latLng.lng;
        //         var coord = '['+latitude+',' +longitute+']';

        //         let latt = console.log(latitude);
        //         return coord;
        // }

        // manisy ilay markers

        // console.log(getLongitudeLatitude("Antananarivo"));

        // var test1 = getLongitudeLatitude (listeparcours[1]);
        // document.getElementById("test").innerHTML = test1;


        // for (let i= 0;i<v.length;i++) {
        // console.log(getLongitudeLatitude(v[0]));
        
        //                                 }

        
        // L.marker(coord[i]).addTo(map);

        // for(let i= 0;i<listeparcours.length;i++) {
        //     getLongitudeLatitude([i]);

        // } 


        document.getElementById("form").reset();
    }

    // asign the form to form variable
    const form = document.getElementById('form');

    // call the submitForm() function when submitting the form
    form.addEventListener('submit', submitForm);






    
        // var test = "Toamasina";

        // var marker = L.marker([35.737448286487595, 51.39876293182373]).addTo(map);
        // var popup = marker.bindPopup('<b>Hello world!</b><br/>I am a popup.');

        // end = document.getElementById("destination").value;



        // lieuparc = document.getElementById("lieuparcours").value;
        // const listeparcours = JSON.parse(lieuparc);

        // for(let i= 0;i<listeparcours.length;i++){
        //     console.log(listeparcours[i]);
        // }

    
    

    


    
    
    
    
    
    