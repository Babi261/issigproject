    var test = document.getElementById('lat').value;
    // console.log("efrgzesrgsevtrgf");


    //avadika tableau
    var tableau = test.split(','); 
    console.log(tableau);

    


    for (var i = 0; i < test.length; i++) {
        marqueurs = new L.marker([test[i][1], toerana[i][2]]).addTo(map);
      }

    console.log(test);