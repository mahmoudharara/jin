@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
    <style>
        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(-115px) !important;
        }

        .sub_menu_autocomplate {
            position: absolute;
            top: 100%;
            z-index: 1;
            background-color: #f5f5f5;
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 6px 0 rgba(0, 0, 6, 0.08);
            overflow: hidden;
            height: 163px;
            overflow-y: scroll;
            display: none;
            transform: translateY(5px);
        }

        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(0px);
        }

        .sub_menu_autocomplate li:not(:last-of-type) {
            border-bottom: 1px solid #eee;
        }

        .sub_menu_autocomplate li {
            padding: 10px;
            cursor: pointer;
        }
    </style>
@endsection
@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.notificationManagement')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('notification.storUserNotify')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(\Session::has('success'))
                            <div class='alert alert-success'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                {{ Session::get('success')}}
                            </div>
                        @endif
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
                                            <label for="device">{{trans('panel.deviceType')}}</label>
                                            <select title="lang" name="device" id="device" class="form-control">
                                                <option value="3">{{trans('panel.all')}}</option>
                                                <option value="1">Android</option>
                                                <option value="2">IOS</option>
                                            </select>
                                            <br>
                                            <input title="num" class="hidden form-control" name="num" type="number" placeholder="العدد">
                                        </div>
                                    </div>
{{--                                    <div class="col">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label for="uses">{{trans('panel.notifySender')}}</label>--}}
{{--                                            <select title="lang" name="uses" id="uses" class="form-control">--}}
{{--                                                <option value="1">{{trans('panel.userAr')}}</option>--}}
{{--                                                <option value="2">{{trans('panel.userTr')}}</option>--}}
{{--                                                <option value="3">{{trans('panel.lastRegister')}}</option>--}}
{{--                                               --}}{{-- <option value="4">الأكثر نشاط</option>--}}
{{--                                            </select>--}}
{{--                                            <br>--}}
{{--                                            <input title="num" class="hidden form-control" name="num" type="number" placeholder="العدد">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.link')}}</label>
                                            <select title="lang" name="type" id="type" class="form-control">
                                                <option value="1">{{trans('panel.vegetables')}}</option>
                                                <option value="2">{{trans('panel.fruits')}}</option>
                                                <option value="6">{{ trans('panel.Market') }}</option>
                                                <option value="5">{{ trans('panel.SpecificItem') }}</option>
                                                <option value="3">{{trans('panel.offers')}}</option>
                                                <option value="4">{{trans('panel.outLink')}}</option>

                                            </select>
                                            <br>
                                            <input title="num" class="hidden form-control" name="url" type="url" placeholder="{{trans('panel.link')}}">
                                            <div class="row  categoryRow hidden" style="margin-top: 10px">
                                                <div class="col">
                                                    <div class="form-group">

                                                        <select class="form-control" id="category" name="category_id">
                                                            <option value="0" selected disabled>{{trans('panel.category')}}...
                                                            </option>

                                                            {{--                                                <option--}}
                                                            {{--                                                    {{ old('category_id') == 4 ? 'selected' : '' }} value="4">الماركت</option>--}}
                                                            @foreach($categories as $category)
                                                                @if($category->id > 3)
                                                                    <option
                                                                        {{ old('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{$category->name_ar}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row  itemRow hidden" style="margin-top: 10px">
                                                <div class="col">
                                                    <div class="form-group inputsw bgblack">

                                                        <input type="text" class="input_future_message form-control" data-id="" >
                                                        <input type="hidden" class="item_id form-control" data-id="" name="item_id">
                                                        <div class="sub_menu_autocomplate ">
                                                            <ul id="itemAjx">

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="uses">{{trans('panel.area')}}</label>
                                            <select title="lang" name="region" id="region" class="form-control">
                                                @if(auth()->user()->role_id == 4 || auth()->user()->role_id == 5 )
                                                    <option value="0" selected>{{trans('panel.all')}}</option>
                                                @endif

                                               @foreach($locations as $location)
                                                    <option value="{{$location->id}}">{{$location->name_ar}}</option>
                                               @endforeach
                                            </select>

                                         </div>
                                    </div>
                                </div>
                                {{--<div class="row">
                                    <div class="col">
                                        <label>المناطق</label>
                                        <div class="input-group">
                                            @foreach($areas as $a)
                                                <input type="checkbox" name="areas[]" value="{{$a->id}}">
                                                {{ $a->name_ar }}                                            &nbsp;
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <hr>--}}
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="titleTr">{{ trans('NotifyTitle') }}</label>
                                            <input class="form-control" id="titleTr" name="title" required value="{{ old('title') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.notificationText')}}</label>
                                            <textarea rows="5" class="form-control" id="nameTr" name="message" required>{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="upload-image">
                                    <h4>{{trans('panel.uplodeImage')}}</h4>
                                    <div class="form-group">
                                        <input type="file" name="image" id="input-file-now" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                    </div>
                                </div>
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('home')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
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
    <script>
        $(document).ready( function () {
            $('.dropify').dropify();
            $('select[name=uses]').change(function () {
               if($(this).val() == 3 || $(this).val() == 4){
                   $('input[name=num]').removeClass('hidden');
                }else{
                   $('input[name=num]').addClass('hidden');
               }
            });
            $('.input_future_message').keyup(function () {
                // $('.sub_menu_autocomplate').addClass('active')
                var self = $(this);

                if (self.val() != '') {
                    $.ajax({
                        url: '{{url('items/getToSelect')}}',
                        type: 'GET',

                        data: {key: self.val()},

                        success: function (data) {
                            var results = data;
                            html = [];
                            jQuery.each(results, function (i, e) {
                                var image = '{{url("imageItem/50x50/")}}' + '/' + e.image;
                                html.push('<li data-id=' + e.id + '> <img src=' + image + ' width="50">' + e.name + ' </li>');
                            });

                            $('#itemAjx').html(html);
                            $('.sub_menu_autocomplate').addClass('active')
                        }
                    });


                } else {
                    $('.sub_menu_autocomplate').removeClass('active')
                }
            });
            $(document).on('click', '.sub_menu_autocomplate li', function () {
                $('.sub_menu_autocomplate').removeClass('active');
                var text = $(this).text();
                var id = $(this).data('id');



                $('.input_future_message').val(text.trim());
                $('.item_id').val(id);
                $('.input_future_message').attr("data-id", id);

            });

            $('select[name=type]').change(function () {
                if($(this).val() == 4){
                    $('input[name=url]').removeClass('hidden');
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').addClass('hidden');

                }else if($(this).val() == 6){
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').removeClass('hidden');
                    $('.itemRow').addClass('hidden');
                }else if($(this).val() == 5){
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').removeClass('hidden');

                }else{
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').addClass('hidden');
                }
            });


        });
    </script>
@endsection



