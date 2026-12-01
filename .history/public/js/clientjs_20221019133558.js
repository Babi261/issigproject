        var map,
          dir;

        map = L.map('map', {
          layers: MQ.mapLayer(),
          center: [ -18.933333, 47.516667 ],
          zoom: 7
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