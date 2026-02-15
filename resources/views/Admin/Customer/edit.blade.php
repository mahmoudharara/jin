@extends('layouts.new_layout_admin')

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.customerManagmentShowCustomer')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        @if(count($errors) > 0 )
            <div class='alert alert-danger'>
                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                <ol>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ol>
            </div>
        @endif
        @if(\Session::has('success'))
            <div class='alert alert-success'>
                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                {{ Session::get('success')}}
            </div>
        @endif
        <div class="page-tabs">
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="edit-bar d-flex">
                        <p class="mt-2">{{trans('panel.customerNumber')}}:
                            <b>{{ $data->mobile }}</b></p>


                        <form method="post" action="{{ route('customer.update.name',$data->id) }}">
                        <p class="mt-2">{{trans('panel.customerName')}}:
                            {{--<b>{{ $data->first_name.' '.$data->last_name }}</b>--}}</p>
                            &nbsp;
                            &nbsp;

                            @csrf
                            <div class="row">
                                <div class="col">
                                    <input type="text" name="first_name" class="form-control" value="{{ $data->first_name}}">
                                </div>
                                &nbsp;
                                <div class="col">
                                    <input type="text" name="last_name" class="form-control" value="{{$data->last_name}}">
                                </div>

                                &nbsp;

                            </div>
                            <p>{{trans('panel.NoteOnCustomer')}}:</p>

                            <div class="col">
                                <textarea  name="notes" class="form-control" >{{$data->notes}}</textarea>
                            </div>

                            &nbsp;
                            <div class="col">
                                <input type="submit" class="form-control btn btn-success btn-sm" value="{{trans('panel.update')}}">
                            </div>
                        </form>
                    </div>

                    @foreach($data->address_data as $row)
                        @if(!empty($row->latitude) or !empty($row->longitude))
                            <div class="edit-panel">
                                <h3><i class="fas fa-home fa-fw"></i> &nbsp; {{ $row->name }}</h3>
                                <br>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="nameMojama3" class="col-sm-3 col-form-label">latitude</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" name="lat_{{$row->id}}" value="{{ $row->latitude }}" id="nameMojama3" placeholder="latitude">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group row mr-2">
                                                    <label for="towerNum" class="col-sm-3 col-form-label">longitude</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" name="long_{{$row->id}}" value="{{ $row->longitude }}" id="towerNum" placeholder="longitude">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                            @foreach($places as $place)
                                            <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="nameMojama3" class="col-sm-3 col-form-label">{{ $place->name_ar }}</label>
                                                    <div class="col-sm-9">
                                                        <input type="hidden" value="{{ $place->id }}" name="places_ids_{{$row->id}}[]">
                                                        <input type="text" class="form-control" name="place_{{$row->id}}[]"
                                                               value="@foreach($row->Places as $cc)@if($cc->place_id == $place->id){!! $cc->details !!}@break(0) @endif @endforeach"
                                                               id="nameMojama3" placeholder="{{ $place->name_ar }}">
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                            @endforeach




                                        <div class="form-group row">
                                            <div class="col-sm-4 offset-4">
                                                <button style="background: #19C8E6" id="save_{{$row->id}}" class="form-control btn btn-primary">{{trans('panel.save')}}</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        {{--<input type="hidden" value="{{ $row->latitude}}" name="lat_{{ $row->id }}">
                                        <input type="hidden" value="{{ $row->longitude }}" name="long_{{ $row->id }}">--}}
                                        <div class="map" id="map_{{$row->id}}">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach



{{--                    @foreach($data->address_data as $row)--}}
{{--                        @if(!empty($row->latitude) or !empty($row->longitude))--}}
{{--                        <div class="edit-panel">--}}
{{--                            <h3><i class="fas fa-home fa-fw"></i> &nbsp; {{ $row->name }}</h3>--}}
{{--                            <br>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-8">--}}
{{--                                    --}}{{--<div class="form-group row">--}}
{{--                                        <label for="cordinates" class="col-sm-2 col-form-label">إحداثيات</label>--}}
{{--                                        <div class="col-sm-10">--}}
{{--                                            <input type="text" class="form-control" id="cordinates" value="25.54853215566">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label for="nameMojama3" class="col-sm-3 col-form-label">latitude</label>--}}
{{--                                                <div class="col-sm-9">--}}
{{--                                                    <input type="text" class="form-control" name="lat_{{$row->id}}" value="{{ $row->latitude }}" id="nameMojama3" placeholder="latitude">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row mr-2">--}}
{{--                                                <label for="towerNum" class="col-sm-3 col-form-label">longitude</label>--}}
{{--                                                <div class="col-sm-9">--}}
{{--                                                    <input type="text" class="form-control" name="long_{{$row->id}}" value="{{ $row->longitude }}" id="towerNum" placeholder="longitude">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label for="nameMojama3" class="col-sm-4 col-form-label">{{trans('panel.collegeName')}}</label>--}}
{{--                                                <div class="col-sm-8">--}}
{{--                                                    <input type="text" class="form-control" name="compound_name_{{$row->id}}" value="{{ $row->compound_name }}" id="nameMojama3" placeholder="{{trans('panel.collegeName')}}">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row mr-2">--}}
{{--                                                <label for="towerNum" class="col-sm-4 col-form-label">{{trans('panel.buildingNumber')}}</label>--}}
{{--                                                <div class="col-sm-8">--}}
{{--                                                    <input type="text" class="form-control" name="building_number_{{$row->id}}" value="{{ $row->building_number }}" id="towerNum" placeholder="{{trans('panel.buildingNumber')}}">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label for="floarNum" class="col-sm-4 col-form-label"> {{trans('panel.apartmentNumber')}}</label>--}}
{{--                                                <div class="col-sm-8">--}}
{{--                                                    <input type="text" class="form-control" name="apartment_number_{{$row->id}}" value="{{ $row->apartment_number }}" id="floarNum" placeholder=" {{trans('panel.apartmentNumber')}}">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="col">--}}
{{--                                            <div class="form-group row mr-2">--}}
{{--                                                <label for="DepNjum" class="col-sm-4 col-form-label">{{trans('panel.floor')}}</label>--}}
{{--                                                <div class="col-sm-8">--}}
{{--                                                    <input type="text" class="form-control" name="floor_number_{{$row->id}}" value="{{ $row->floor_number }}" id="DepNjum" placeholder="{{trans('panel.floor')}}">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-group row">--}}
{{--                                        <label for="details" class="col-sm-2 col-form-label">{{trans('panel.additionalDescription')}}</label>--}}
{{--                                        <div class="col-sm-10">--}}
{{--                                            <textarea class="form-control" name="other_details_{{$row->id}}" id="details" placeholder="" rows="5">{{ $row->other_details }}</textarea>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}


{{--                                    <div class="form-group row">--}}
{{--                                        <div class="col-sm-4 offset-4">--}}
{{--                                            <button style="background: #19C8E6" id="save_{{$row->id}}" class="form-control btn btn-primary">{{trans('panel.save')}}</button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-4">--}}
{{--                                    --}}{{--<input type="hidden" value="{{ $row->latitude}}" name="lat_{{ $row->id }}">--}}
{{--                                    <input type="hidden" value="{{ $row->longitude }}" name="long_{{ $row->id }}">--}}
{{--                                    <div class="map" id="map_{{$row->id}}">--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        @endif--}}
{{--                    @endforeach--}}

                </div>
            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&callback=initialize"
            async defer></script>

    <script>
        function initialize()
        {

            @foreach($data->address_data as $val)
                @if(!empty($val->latitude) or !empty($val->longitude))
                var map_{{$val->id}} = new google.maps.Map(document.getElementById("map_{{$val->id}}"),  {
                    zoom: 13,
                    center: new google.maps.LatLng("{{$val->latitude}}","{{ $val->longitude }}"),
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                });

                var myMarker_{{ $val->id }} = new google.maps.Marker(
                    {
                        position: new google.maps.LatLng("{{$val->latitude}}","{{ $val->longitude }}"),
                        map: map_{{$val->id}},
                        title:"{{ $val->name }}"
                    });

                map_{{$val->id}}.addListener('click', function(event) {
                    myMarker_{{ $val->id }}.setMap(null);
                    myMarker_{{ $val->id }} = new google.maps.Marker(
                        {
                            position: event.latLng,
                            map: map_{{$val->id}},
                            title:"{{ $val->name }}"
                        });
                    $('input[name=lat_{{$val->id}}]').val(event.latLng.lat());
                    $('input[name=long_{{$val->id}}]').val(event.latLng.lng());

                });

                $('#save_{{$val->id}}').click(function () {
                    {{--var compound_name = $('input[name=place_{{$val->id}}]').val();--}}

                    {{--var building_number = $('input[name=building_number_{{$val->id}}]').val();--}}
                    {{--var apartment_number = $('input[name=apartment_number_{{$val->id}}]').val();--}}
                    {{--var floor_number = $('input[name=floor_number_{{$val->id}}]').val();--}}
                    {{--var other_details = $('textarea[name=other_details_{{$val->id}}]').val();--}}

                    //var places = $('input[name=place_{{$val->id}}]').val();
                    var places = $("input[name='place_{{$val->id}}[]']")
                        .map(function(){
                            if($(this).val() !== "") return $(this).val();
                        }).get();

                    var places_ids = $("input[name='places_ids_{{$val->id}}[]']")
                        .map(function(){return $(this).val();}).get();
                    var lat = $('input[name=lat_{{$val->id}}]').val();
                    var long = $('input[name=long_{{$val->id}}]').val();
                    //alert(places);
                    $.ajax({
                       url: '{{ route('customer.update') }}',
                       type: 'POST',
                        data: {
                            places : places,
                            places_ids : places_ids,
                            // building_number : building_number,
                            // apartment_number : apartment_number,
                            // floor_number : floor_number,
                            // other_details : other_details,
                            lat : lat,
                            long : long,
                            customer_id : '{{$data->id}}',
                            id : '{{$val->id}}',
                        },
                        success: function (data) {
                           //console.table(data);
                            location.reload();
                        }
                    });

                });
            @endif
            @endforeach

        }





    </script>

@endsection
