@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
@endsection



@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.DeliveryUpdate')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('new.delivery.update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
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
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.nameArabic')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="full_name" value="{{$data->full_name}}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameArabic')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="mobile">{{trans('panel.mobile')}}</label>
                                            <input type="text" class="form-control" id="mobile" name="mobile"  value="{{$data->mobile}}" aria-describedby="nameHelp" placeholder="{{trans('panel.mobile')}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="vehicle_type">{{trans('panel.vehicle_type')}}</label>
                                            <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" value="{{$data->vehicle_type}}" aria-describedby="nameHelp" placeholder="{{trans('panel.vehicle_type')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="vehicle_number">{{trans('panel.vehicle_number')}}</label>
                                            <input type="text" class="form-control" id="vehicle_number" name="vehicle_number"  value="{{$data->vehicle_number}}" aria-describedby="nameHelp" placeholder="{{trans('panel.vehicle_number')}}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="new-password">{{trans('panel.NewPassword')}}</label>
                                            <input type="password" class="form-control" id="new-password" name="new_password" value="" aria-describedby="nameHelp" placeholder="{{trans('panel.NewPassword')}}">
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.type')}}</label>
                                            <select name="type" id="type" class="form-control">
                                                <option {{ $data->type  == 1 ? 'selected' : '' }} value="1">{{trans('panel.all')}}</option>
                                                <option {{ $data->type  == 2 ? 'selected' : '' }} value="2">{{trans('panel.delivery')}}</option>
                                                <option {{ $data->type  == 3 ? 'selected' : '' }} value="3">{{trans('panel.maker')}}</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="lang">{{trans('panel.language')}}</label>
                                        <select name="lang" id="lang" class="form-control">
                                            <option {{ $data->lang  == 0 ? 'selected' : '' }} value="0">{{trans('panel.all')}}</option>
                                            <option {{ $data->lang  == 1 ? 'selected' : '' }} value="1">{{trans('panel.arabic')}}</option>
                                            <option {{ $data->lang  == 2 ? 'selected' : '' }} value="2">{{trans('panel.turkish')}}</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="location_id">{{trans('panel.SelectedLocation')}}</label>
                                        <select name="location_id" id="location_id" class="form-control">
                                            <option value="0" selected disabled>{{trans('panel.SelectedLocation')}}</option>
                                            @foreach($locations as $location)
                                                <option {{ $data->location_id  == $location->id ? 'selected' : '' }} value="{{ $location->id }}">{{ $location->name_ar }}</option>
                                            @endforeach


                                        </select>
                                    </div>
                                </div>
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('delivery.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


@endsection


@section('js')
    <script src="{{ asset('global/vendor/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('global/js/Plugin/dropify.js') }}"></script>
    <script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.dropify').dropify();
        });
    </script>
@endsection
