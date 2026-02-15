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
                        <h1>{{trans('panel.OrdersMap')}}</h1>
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
                                <div class="col-3  " style="margin:auto">
                                    <label for="lang">{{trans('panel.deliveryTimes')}} </label>
                                    <div class="form-group">
                                        <select name="workingTime" id="workingTime" class="form-control">
                                            <option value="0">{{trans('panel.all')}}</option>
                                            @foreach($workingTime as $time)
                                                <option  {{ request()->get('extra_search') == $time->id ? 'selected' : '' }}
                                                    value="{{$time->id}}">{{$time['time_from'] . ' - ' . $time['time_to']}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-3  " style="margin:auto">
                                    <label for="lang">{{trans('panel.areas')}} </label>
                                    <div class="form-group">
                                        <select name="location" id="location" class="form-control">
                                            <option value="0">{{trans('panel.all')}}</option>
                                            @foreach($locations as $location)
                                                <option {{ request()->get('location') == $location->id ? 'selected' : '' }}
                                                    value="{{$location->id}}">
                                                    @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                                        {{$location['name_ar'] }}
                                                    @else
                                                        {{$location['name_tr'] }}
                                                    @endif

                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-3  " style="margin:auto">
                                    <label for="lang">{{trans('panel.Status')}} </label>
                                    <div class="form-group">
                                        <select name="state" id="state" class="form-control">
                                            <option {{ request()->get('state') == "" ? 'selected' : '' }} value=" ">{{trans('panel.all')}}</option>
                                            <option {{ request()->get('state') == "0" ? 'selected' : '' }} value="0">{{trans('panel.NotReady')}}</option>
                                            <option {{ request()->get('state') == "1" ? 'selected' : '' }} value="1">{{trans('panel.BeingProcessed')}}</option>
                                            <option {{ request()->get('state') == "2" ? 'selected' : '' }} value="2">{{trans('panel.InProgress')}}</option>
                                            <option {{ request()->get('state') == "3" ? 'selected' : '' }} value="3">{{trans('panel.Delivered')}}</option>


                                        </select>
                                    </div>
                                </div>
                            </div>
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

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&libraries=geometry&callback=initMap"
            async defer></script>


    <script>
        var markers = [] , map;
        var marker, i;
        var bermudaTriangle;


        var infowindow ;
        function initMap() {
            // Create the map.
            map = new google.maps.Map(document.getElementById('map_canvas'), {
                zoom: 8,
                center: new google.maps.LatLng('{{ isset($data[0]->location_data->latitude) ? $data[0]->location_data->latitude : '40.24944538240107' }}', '{{ isset($data[0]->location_data->latitude) ? $data[0]->location_data->longitude : '29.885569803559555' }}'),
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            infowindow = new google.maps.InfoWindow();
            @foreach($data as $row)
                markers.push([
                    new google.maps.LatLng('{{ $row->location_data->latitude }}','{{ $row->location_data->longitude }}'),
                '{{ $row->location_data->name }}',
                '{{ $row->customer_data->first_name }}',
                '{{ $row->id }}',
                '{{ $row->customer_data->id }}',
            ]);
            @endforeach

            for(var i = 0; i<markers.length; i++){
                 marker = new google.maps.Marker({
                    position: markers[i][0],
                    map: map,
                     title: markers[i][2]
                });
                var cc = "";



                google.maps.event.addListener(marker, 'click', (function(marker, i) {
                    return function() {

                        $.ajax({
                            url:' {{ route('orders.info.map') }}',
                            type:'POST',
                            data: { _token: "{{ csrf_token() }}",
                                order_id : markers[i][3],
                                customer_id : markers[i][4], },
                            success:function (res) {
                                infowindow.setContent(res);
                                infowindow.open(map, marker);

                            }
                        });


                    }
                })(marker, i));
            }


            /*marker = new google.maps.Marker({
                position: new google.maps.LatLng(40.24944538240107, 29.885569803559555),
                map: map
            });*/



        }

        function ch(id,state){
            $.ajax({
                type: 'post',
                url: '{{route('orders.updateDeliveryStatus')}}',
                data: {
                    'id': id,
                    'state': state,
                },
                success: function (data) {
                    console.log(data);
                }
            });
        }

        function ChangeDelivery(id,delivery_id){
            $.ajax({
                url: '{{ route('orders.liveUpdate') }}',
                type: 'post',
                data: {
                    'order_id': id,
                    'field': 'delivery_id',
                    'value': delivery_id,
                },
                success: function (data) {
                    if (data == -1) {
                        alert( '{{trans('file.ServerError')}}');
                        return false;
                    }

                    console.log(data);

                }
            });
        }


        $('select[name=workingTime]').change(function () {
            var id = $(this).val();
            var l_id = $('select[name=location]').val();
            var s_id = $('select[name=state]').val();
            window.location.href = '{{ route("orders.daily.view.map") }}?location='+l_id+'&extra_search='+id+'&state='+s_id;

        });

        $('select[name=location]').change(function () {
            var id = $(this).val();
            var w_id = $('select[name=workingTime]').val();
            var s_id = $('select[name=state]').val();
            window.location.href = '{{ route("orders.daily.view.map") }}?location='+id+'&extra_search='+w_id+'&state='+s_id;

        });

        $('select[name=state]').change(function () {
            var id = $(this).val();
            var w_id = $('select[name=workingTime]').val();
            var l_id = $('select[name=location]').val();
            window.location.href = '{{ route("orders.daily.view.map") }}?location='+l_id+'&extra_search='+w_id+'&state='+id;

        });







    </script>

@endsection

