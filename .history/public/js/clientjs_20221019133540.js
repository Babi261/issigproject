        var map,
          dir;

        map = L.map('map', {
          layers: MQ.mapLayer(),
          center: [ 38.895345, -77.030101 ],
          zoom: 15
        });

        dir = MQ.routing.directions();

        dir.route({
          locations: [
            { latLng: { lat:  -18.933333, lng:   47.516667 } },
            { latLng: { lat:  -15.7167, lng:  46.3167 } }
          ]
        });

        map.addLayer(MQ.routing.routeLayer({
          directions: dir,
          fitBounds: true
        }));