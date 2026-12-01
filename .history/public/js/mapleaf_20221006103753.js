    // default map layer
    let map = L.map('map', {
        layers: MQ.mapLayer(),
        center: [-18.933333, 47.516667],
        zoom: 7
    });


    

    function runDirection(start, end) {
        
        // recreating new map layer after removal
        map = L.map('map', {
            layers: MQ.mapLayer(),
            center: [-18.933333, 47.516667],
            zoom: 7
        });
        
        var dir = MQ.routing.directions();

        // var test = MQ.routing.directions();
        // var toerana = "Toamasina";
        // test.route({
        //     locations: [
        //         test1
        //     ]
        // });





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

        
        // lieuparc = document.getElementById("lieuparcours").value;
        // const listeparcours = JSON.parse(lieuparc);

        // for(let i= 0;i<listeparcours.length;i++){
        //     console.log(listeparcours[i]);
        // }
        
        event.preventDefault();

        // delete current map layer
        map.remove();

        // getting form data
        start = document.getElementById("start").value;
        end = document.getElementById("destination").value;


        // run directions function
        runDirection(start, end);


        // var test = "Toamasina";

        var marker = L.marker([35.737448286487595, 51.39876293182373]).addTo(map);
        var popup = marker.bindPopup('<b>Hello world!</b><br/>I am a popup.');

        


        async function getLongitudeLatitude () {
            var toerana = 'Toamasina';
            const api_url = 'http://www.mapquestapi.com/geocoding/v1/address?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C&location='+$toerana;
            const response = await fetch (api_url);
            const data = await response.json();

            // let name = jsonArray[0].valueInput;
            // const test = JSON.parse(data);
            var latitude = data.results[0].locations[0].latLng.lat
            var longitute = data.results[0].locations[0].latLng.lng;

            // var coord = [latitude,longitute];
            console.log(latitude);
        }

        // console.log(latitude);
        getLongitudeLatitude ();


        // $.getJSON('http://www.mapquestapi.com/geocoding/v1/address?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C&location=Toamasina', function(data) {
        //     console.log(data);
        // });


        // var toerana = ['Toamasina'];
        // var latitudeLongitude = toerana.getLatLng();
        // var marker = L.marker(latitudeLongitude);
        // marker.addTo(map);



        
        // reset form
        document.getElementById("form").reset();
    }

    // asign the form to form variable
    const form = document.getElementById('form');

    // call the submitForm() function when submitting the form
    form.addEventListener('submit', submitForm);

    
    

    


    
    
    
    
    
    