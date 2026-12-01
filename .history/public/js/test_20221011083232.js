// let test = document.getElementById("latitude").value;



var coords = [<?php @foreach ($coords as $cd) {{$cd->long}} @endforeach ?>];
console.log(coords[1]);
// const listeparcours = JSON.parse(test);

// for (ex in test) {
//     console.log(test);
// }

// for(let i = 0; i < test.length; i++) {
//     console.log(test[i]);
// }
