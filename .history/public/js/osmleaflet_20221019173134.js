    var map = L.map('map').setView([-18.933333, 47.516667], 7);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);


    L.Routing.control({
        waypoints: [
        L.latLng(-18.933333, 47.516667),
        L.latLng(-15.7167, 46.3167)
        ]
    }).addTo(map);

    L.marker([50.5, 30.5]).addTo(map)