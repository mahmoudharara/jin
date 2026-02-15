@extends('layouts.new_layout_admin')
@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.updateAreas')}}</h1>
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
                    <div class="row">
                        <div class="col-md-4">
                            <div class="activation mt-3">
                                <input type="button" id="saveLocations" class="btn btn-primary btn-block" value="{{trans('panel.save')}}"/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="activation mt-3">
                                <input type="button" id="deleteMarkers" class="btn btn-warning btn-block" value="{{trans('panel.delete')}}"/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="activation mt-3">
                                <a href="{{route('system.locations.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection



@section('js')

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&libraries=geometry&callback=initMap"
            async defer></script>


    <script>
        var markers = [] , map,i=0;
        var bermudaTriangle;
        //lats.push(28.561287);


        function initMap() {
            // Create the map.
             map = new google.maps.Map(document.getElementById('map_canvas'), {
                zoom: 4,
                center: new google.maps.LatLng(40.24944538240107, 29.885569803559555),
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            /*var triangleCoords = [
                    {lat: 25.774, lng: -80.190},
                    {lat: 18.466, lng: -66.118},
                    {lat: 32.321, lng: -64.757}
                ];*/
            var triangleCoords = [];

            @foreach($locations as $location)
            triangleCoords.push(new google.maps.LatLng('{{$location->lat}}','{{$location->lng}}'));
            @endforeach

            // Construct the polygon.
             bermudaTriangle = new google.maps.Polygon({
                paths: triangleCoords,
                strokeColor: '#FF0000',
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: '#FF0000',
                fillOpacity: 0.35,
                editable: true,
                draggable: true,

            });
            bermudaTriangle.setMap(map);

            console.log(google.maps.geometry.poly.containsLocation(new google.maps.LatLng(41.11586296852819,28.770112554062734), bermudaTriangle));


            // Construct the circle for each value in citymap.
            // Note: We scale the area of the circle based on the population.

        }



        $('#deleteMarkers').click(function () {
            bermudaTriangle.setMap(null);
            var triangleCoords = [
                {lat: 41.08945543672987, lng: 28.801087703582766},
                {lat: 41.077939741691004, lng: 28.830270137664797},
                {lat: 41.0894554367299, lng: 28.834390010711672},
                {lat: 41.10076744709626, lng: 28.8057225607605},
                {lat: 41.08916051745174, lng: 28.80100187289429}
            ];
            bermudaTriangle = new google.maps.Polygon({
                paths: triangleCoords,
                strokeColor: '#FF0000',
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: '#FF0000',
                fillOpacity: 0.35,
                editable: true,
                draggable: true,
            });
            bermudaTriangle.setMap(map);
        });

        $('#saveLocations').click(function () {
            var latsLong = [];
            var vertices = bermudaTriangle.getPath();

            for (var i =0; i < vertices.getLength(); i++) {
                var xy = vertices.getAt(i);
                latsLong.push(xy.lat()+','+xy.lng());
            }



            // //alert("saveLocations");
            // //console.table(bermudaTriangle.getPath().o.length);
            // var latsLong = [];
            //
            // for (var i=0; i< bermudaTriangle.getPath().o.length; i++){
            //     console.table(bermudaTriangle.getPath().o.getArray());
            //     latsLong.push(bermudaTriangle.getPath().o[i].lat()+','+bermudaTriangle.getPath().g[i].lng());
            // }

            //alert(latsLong);

           if(latsLong.length > 0){
                $.ajax({
                    url:'{{ route('system.locations.data.update',$type) }}',
                    type: 'POST',
                    data: {
                        lats: latsLong,
                    },
                    success: function (data) {
                        lats = [];
                        latsLong = [];
                        window.location.reload();
                    }
                })
            }
        });


    </script>

@endsection

