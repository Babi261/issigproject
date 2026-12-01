let map = L.map('map', {
    layers: MQ.mapLayer(),
    center: [-18.933333, 47.516667],
    zoom: 6
});

// map = L.map('map', {
//     layers: MQ.mapLayer(),
//     center: [-18.933333, 47.516667],
//     zoom: 6
// });


// var test = L.Routing.control({
//     waypoints: [
//         L.latLng(-18.933333, 47.516667),
//         L.latLng(-15.7167, 46.3167)
//     ],

//     showAlternatives: true,
//     altLineOptions: {
//         styles: [
//             { color: 'black', opacity: 0.15, weight: 9 },
//             { color: 'white', opacity: 0.8, weight: 6 },
//             { color: 'blue', opacity: 0.5, weight: 2}
//         ]

//     }

// }).addTo(map);
