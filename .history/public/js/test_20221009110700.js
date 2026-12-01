lieuparc = document.getElementById("lieuparcours").value;
const listeparcours = JSON.parse(lieuparc);

var toerana= Array(); 
for(let i= 0;i<listeparcours.length;i++){
    toerana.push(listeparcours[i]); 
}

console.log(toerana[0]);

async function getLongitudeLatitude (toerana) {

   for(let i = 0; i<toerana.lenght; i++) {
        const api_url = 'http://www.mapquestapi.com/geocoding/v1/address?key=csVYMfXk5rmVG6RV7jdxGycfQTTrRg3C&location='+toerana[i]+', Madagascar';
        const response = await fetch (api_url);
        const data = await response.json();

        var latitude = data.results[0].locations[0].latLng.lat[i];
        var longitude = data.results[0].locations[0].latLng.lng[i];

        //         var coord = '['+latitude+',' +longitute+']';
        //          var testtab = Array ();
        
            // testtab.push(data[i]); 
            // console.log(testtab[i]);
        

        console.log(latitude[i]);
                                        

        for (var i = 0; i < toerana.length; i++) {
            marker = new L.marker([latitude[i], longitude[i]]).addTo(map);
          }

        }

//         let latt = console.log(latitude);
//         return coord;
}