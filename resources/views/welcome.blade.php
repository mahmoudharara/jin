<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
    <meta charset="utf-8">
    <title>Polygon Auto-Completion</title>
    <style>
        /* Always set the map height explicitly to define the size of the div
         * element that contains the map. */
        #map {
            height: 100%;
        }
        /* Optional: Makes the sample page fill the window. */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
<div id="map" style="width: 100%; height: 500px"></div>
<script>

    // This example creates a simple polygon representing the Bermuda Triangle. Note
    // that the code specifies only three LatLng coordinates for the polygon. The
    // API automatically draws a stroke connecting the last LatLng back to the first
    // LatLng.

    function initialize() {
        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 5,
            center: {lat: 37.35, lng: -122.0},
            mapTypeId: 'terrain'
        });

        // Define the LatLng coordinates for the polygon's path. Note that there's
        // no need to specify the final coordinates to complete the polygon, because
        // The Google Maps JavaScript API will automatically draw the closing side.
        var triangleCoords = [
            {lat: 41.116439552663664, lng: 28.771683276862632},
            {lat: 41.117862116054326, lng: 28.845497668952476},
            {lat: 41.083065133787386, lng: 28.84635597583724},
            {lat: 41.08228878273578, lng: 28.774086536139976},
        ];

        var bermudaTriangle = new google.maps.Polygon({
            paths: triangleCoords,
            strokeColor: '#FF0000',
            strokeOpacity: 0.8,
            strokeWeight: 3,
            fillColor: '#FF0000',
            fillOpacity: 0.35
        });
        bermudaTriangle.setMap(map);
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&callback=initialize"
        async defer></script>
</body>
</html>
