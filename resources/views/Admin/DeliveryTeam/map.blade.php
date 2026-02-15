@extends('layouts.new_layout_admin')
@section('content')
    <style>
        .gm-style-iw-d{
            padding: 10px !important;
        }
    </style>
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.DeliveryMap')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="map_canvas" style="width: 100%; height: 500px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection



@section('js')
    <script src="https://www.gstatic.com/firebasejs/7.15.4/firebase-app.js"></script>

    <!-- If you enabled Analytics in your project, add the Firebase SDK for Analytics -->
    <script src="https://www.gstatic.com/firebasejs/7.15.4/firebase-analytics.js"></script>

    <!-- Add Firebase products that you want to use -->
    <script src="https://www.gstatic.com/firebasejs/7.15.4/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/7.15.4/firebase-database.js"></script>





    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&libraries=geometry&callback=initMap"
            async defer></script>





    <script>


        var config = {
            apiKey: " AIzaSyB8YagL2BMQ-vpb52kDNtcdSQSM7zFX4YQ",
            authDomain: "pazar-4dc91.firebaseapp.com",
            databaseURL: "https://pazar-4dc91.firebaseio.com",
            projectId: "pazar-4dc91",
            storageBucket: "pazar-4dc91.appspot.com",
            messagingSenderId: "65211879809",
            appId: "1:48910429870:android:3feaace968ac046c",
            measurementId: "G-8GSGZQ44ST"
        };


        firebase.initializeApp(config);

        var database = firebase.database();


        function writeUserData(userId, latutide, longitude) {
            database.ref('driver/'+userId).set({
                    latutide: latutide,
                    longitude: longitude

            });
        }

        function getRandomInRange(from, to, fixed) {
            return (Math.random() * (to - from) + from).toFixed(fixed) * 1;
            // .toFixed() returns string, so ' * 1' is a trick to convert to number
        }






        var markers = [] , markers_n = [] , map;
        var marker = [], i;
        var bermudaTriangle;


        var infowindow ;
        function initMap() {
            // Create the map.
            map = new google.maps.Map(document.getElementById('map_canvas'), {
                zoom: 8,
                center: new google.maps.LatLng('{{ isset($data[0]->latitude) ? $data[0]->latitude : '40.24944538240107' }}', '{{ isset($data[0]->location_data->latitude) ? $data[0]->location_data->longitude : '29.885569803559555' }}'),
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            infowindow = new google.maps.InfoWindow();
            @foreach($data as $row)
                markers.push('{{ $row->id }}');
                markers_n.push('{{ $row->full_name }}');
                /*markers.push([
                    {{ $row->id }},
                    '{{ $row->name }}',
                ]);*/
            @endforeach

                infowindow = new google.maps.InfoWindow();

            var leadsRef = database.ref('driver');


            leadsRef.on('value', function(snapshot) {
                snapshot.forEach(function(childSnapshot) {
                    var childkey = childSnapshot.key;
                    var childData = childSnapshot.val();

                    var check = inArray(childkey,markers);
                    if(check != 0){

                        try {
                            marker[childkey].setMap(null);
                        }catch (e) {
                            console.log(childkey);
                        }


                        marker[childkey] = new google.maps.Marker({
                            id: childkey,
                            position: new google.maps.LatLng(childData.latutide, childData.longitude),
                            map: map,
                            title: markers_n[check]
                        });

                        google.maps.event.addListener(marker, 'click', (function(marker, i) {
                            return function() {
                                infowindow.setContent(markers_n[check]);
                                infowindow.open(map, marker);

                            }
                        })(marker, i));

                    }
                });
            });

            /*for(var i = 0; i<markers.length; i++){
                marker = new google.maps.Marker({
                    position: markers[i][0],
                    map: map,
                    title: markers[i][1]
                });
                var cc = "";



           }*/


            /*marker = new google.maps.Marker({
                position: new google.maps.LatLng(40.24944538240107, 29.885569803559555),
                map: map
            });*/



        }




        function inArray(needle, haystack) {
            var length = haystack.length;
            for(var i = 0; i < length; i++) {
                if(haystack[i] == needle) return i;
            }
            return false;
        }

        /*setInterval(function () {
            writeUserData(3,getRandomInRange(-180, 180, 3),getRandomInRange(-180, 180, 3));
            //writeUserData(5,getRandomInRange(-180, 180, 3),getRandomInRange(-180, 180, 3));
            writeUserData(13,getRandomInRange(-180, 180, 3),getRandomInRange(-180, 180, 3));
            //writeUserData(14,getRandomInRange(-180, 180, 3),getRandomInRange(-180, 180, 3));

        },5000);*/




    </script>

@endsection

