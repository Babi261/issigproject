    var latitude = document.getElementById('lat').value;
    var longitude = document.getElementById('long').value;
    // console.log("efrgzesrgsevtrgf");


    //avadika tableau
    var lat_tableau = latitude.split(','); 
    console.log(tableau);

    


    for (var i = 0; i < test.length; i++) {
        marqueurs = new L.marker([lat_tableau[i], toerana[i]]).addTo(map);
      }

    console.log(test);