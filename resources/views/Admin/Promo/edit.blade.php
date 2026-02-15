@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
    <link rel="stylesheet" href="{{ asset('new_assets/css/date.css') }}">
    {{--
        <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    --}}
    <style>
        .input-group-append{
            display: none !important;
        }
        .gj-picker-bootstrap{
            direction: ltr !important;
        }
        .input-group > .custom-select:not(:last-child), .input-group > .form-control:not(:last-child){
            border-radius: 10px !important;
        }
    </style>
@endsection



@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.editPromo')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('promo.update',$data->id)}}" method="POST" enctype="multipart/form-data">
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
                                            <label for="nameAr">{{trans('panel.promoCodeDiscount')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="codetext" value="{{ $data->codetext }}"
                                                   aria-describedby="nameHelp" placeholder="{{trans('panel.promoCodeDiscount')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.amountDiscount')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="discount"  value="{{ $data->discount }}"
                                                   aria-describedby="nameHelp" placeholder="{{trans('panel.amountDiscount')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.type')}}</label>
                                            <select id="type" class="form-control" title="" name="type">
                                                <option @if($data->type == 0) {{'selected'}} @endif value="0">%</option>
                                                <option @if($data->type == 1) {{'selected'}} @endif value="1">{{trans('panel.value')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="startDate">{{trans('panel.fromDate')}}</label>
                                            <input  type="text" class="form-control" id="startDate"
                                                    name="date_from" value="{{ $data->date_from }}"  placeholder="{{trans('panel.fromDate')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="endDate">{{trans('panel.toDate')}}</label>
                                            <input type="text" class="form-control" id="endDate"
                                                   name="date_to"  value="{{ $data->date_to }}"  placeholder="{{trans('panel.toDate')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.used')}}</label>
                                            <select id="type" class="form-control" title="" name="once">
                                                <option @if($data->once == 0) {{'selected'}} @endif value="0">{{trans('panel.oneTime')}}</option>
                                                <option @if($data->once == 1) {{'selected'}} @endif value="1">{{trans('panel.manyTime')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                    <div class="form-group">
                                        <label class="switch toggle-switch">
                                            <input type="checkbox" name="active" @if($data->active == 1) {{ "checked='checked'" }} @endif>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('promo.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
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
    <script src="{{ asset('new_assets/js/date.js') }}"></script>
    {{--
        <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    --}}
    <script>
        $(document).ready(function () {
            $('.dropify').dropify();
        });
    </script>
    <script>
        var today = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
        $('#startDate').datepicker({
            uiLibrary: 'bootstrap4',
            minDate: today,
            format: 'yyyy-mm-dd',
            maxDate: function () {
                return $('#endDate').val();
            }
        });
        $('#endDate').datepicker({
            uiLibrary: 'bootstrap4',
            format: 'yyyy-mm-dd',
            minDate: function () {
                return $('#startDate').val();
            }
        });
    </script>
@endsection
