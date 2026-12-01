lieuparc = document.getElementById("lieuparcours").value;
const listeparcours = JSON.parse(lieuparc);

var v= Array(); 
for(let i= 0;i<listeparcours.length;i++){
     v.push(listeparcours[i]); 
}

console.log(v[0]);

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