// let map = L.map('map', {
//     layers: MQ.mapLayer(),
//     center: [57.74, 11.94],
//     zoom: 6
// });

// var latitude = document.getElementById('lat').value;
// var longitude = document.getElementById('long').value;
// var agcontact = document.getElementById('contact').value;
// var aglieux = document.getElementById('lieux').value;

// var lat_tableau = latitude.split(','); 
// var long_tableau = longitude.split(','); 
// var agcontact_tableau = agcontact.split(','); 
// var agencelieux_tableau = aglieux.split(',');


// for (var i = 0; i < lat_tableau.length; i++) {
//     var marqueur = new L.marker([lat_tableau[i], long_tableau[i]], {icon: icones}).addTo(map).bindPopup("<b> Agence : </b>" + agencelieux_tableau[i] + "<br> <b> Contact : </b>" + agcontact_tableau[i] + " <br> <b> Horaire : </b> 08h à 16h");
//   }    

  
  // L.Routing.control({
  //   waypoints: [
  //     L.latLng(57.74, 11.94),
  //     L.latLng(57.6792, 11.949)
  //   ]
  // }).addTo(map);