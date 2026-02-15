
<!DOCTYPE html>
<html>
<head>

    <script src="http://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCgyFsqxjw3Aj76ne8xtbHyh2L-I69EQ24&callback=initMap"
            async defer></script>

    <title>Simple Map</title>
    <meta name="viewport" content="initial-scale=1.0">
    <meta charset="utf-8">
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
<div id="map"></div>
<script>
    var map;
    var lat = -25.363;
    var long = 131.044;
    function initMap() {
        var myLatLng = {lat: parseFloat(lat), lng: parseFloat(long)};

        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 4,
            center: myLatLng
        });

        var marker = new google.maps.Marker({
            position: myLatLng,
            map: map,
            title: 'Hello World!'
        });
    }
    


</script>
</body>
</html>
