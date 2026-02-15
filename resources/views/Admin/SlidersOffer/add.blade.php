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
                        <h1>{{trans('panel.slider/AddImage')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('slidersOffer.insert')}}" method="POST" enctype="multipart/form-data">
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
{{--                                <div class="row">--}}
{{--                                    <div class="col">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label for="nameAr">{{trans('panel.nameArabic')}}</label>--}}
{{--                                            <input type="text" class="form-control" id="nameAr" name="text_ar" value="{{ old('text_ar') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameArabic')}}">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="col">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label for="nameTr">{{trans('panel.nameTurkish')}}</label>--}}
{{--                                            <input type="text" class="form-control" id="nameTr" name="text_tr"  value="{{ old('text_tr') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameTurkish')}}">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <div class="row">
                                    <div class="col">
                                        <div class="upload-image">
                                            <label for="input-file-now">{{trans('panel.imageArabic')}}</label>
                                            <div class="form-group">
                                                <input type="file" name="image_ar" id="input-file-now" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="upload-image">
                                            <label for="input-file-now1">{{trans('panel.imageTurkish')}}</label>
                                            <div class="form-group">
                                                <input type="file" name="image_tr" id="input-file-now1" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px">
                                    <div class="col">
                                        <label>{{trans('panel.customerType')}}</label>
                                        <div class="input-group">
                                            <div class="radio" style="margin-left: 5px">
                                                <label><input type="radio" value="0" name="customer_type"
                                                              checked>{{trans('panel.all')}}</label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="1"
                                                              name="customer_type">{{trans('panel.customerAr')}} </label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="2"
                                                              name="customer_type">{{trans('panel.customerTr')}}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label>{{ trans('panel.areas') }}</label>
                                        <div class="form-group">
                                            @if(auth()->user()->role_id == 4 || auth()->user()->role_id == 5 )
                                            <input id="checkAll" type="checkbox" value="1" name="to_all"> {{ trans('panel.all') }}
                                            @endif
                                            @foreach($locations as $location)
                                                <input type="checkbox" class="ck" id="location_id" name="locations[]" value="{{ $location->id }}" aria-describedby="nameHelp" placeholder="{{trans('panel.NewPassword')}}">
                                                @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                                    {{ $location->name_ar }}
                                                @else
                                                    {{ $location->name_tr }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px">
                                    <div class="col">
                                        <label>{{ trans('panel.SliderType') }}</label>
                                        <div class="input-group">
                                            <div class="radio" style="margin-left: 15px">
                                                <label><input type="radio" value="1" name="offerType"
                                                              checked>{{ trans('panel.SliderLink') }}</label>
                                            </div>
                                            <div class="radio "  style="margin-left: 15px">
                                                <label><input type="radio" value="2"
                                                              name="offerType">{{ trans('panel.SliderCategory') }} </label>
                                            </div>
                                            <div class="radio"  style="margin-left: 15px">
                                                <label><input type="radio" value="3"
                                                              name="offerType">{{ trans('panel.SliderItem') }} </label>
                                            </div>
                                            <div class="radio"  style="margin-left: 15px">
                                                <label><input type="radio" value="4"
                                                              name="offerType">{{ trans('panel.NoInteractive') }}  </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row  linkRow"  style="margin-top: 10px">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{ trans('panel.link') }}</label>
                                            <input type="text" class="form-control" id="link" name="link"
                                                   value="{{ old('link') }}" aria-describedby="nameHelp"
                                                   placeholder="{{ trans('panel.link') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row  categoryRow hidden" style="margin-top: 10px">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="category">{{trans('panel.category')}}</label>
                                            <select class="form-control" id="category" name="category_id">
                                                <option value="0" selected disabled>{{trans('panel.category')}}...
                                                </option>
                                                @foreach($categories as $category)
                                                    @if($category->id < 4)
                                                        <option
                                                            {{ old('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{$category->name_ar}}</option>
                                                    @endif
                                                @endforeach
                                                {{--                                                <option--}}
                                                {{--                                                    {{ old('category_id') == 4 ? 'selected' : '' }} value="4">الماركت</option>--}}

                                                <optgroup label="{{trans('panel.Market')}}">
                                                    @foreach($categories as $category)
                                                        @if($category->id > 3)
                                                            <option
                                                                {{ old('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{$category->name_ar}}</option>
                                                        @endif
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row  itemRow hidden" style="margin-top: 10px">
                                    <div class="col">
                                        <div class="form-group inputsw bgblack">
                                            <label class="n_label">{{ trans('panel.SelectItem') }} </label>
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
                            <div class="col-md-4">
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                    <div class="form-group">
                                        <input data-plugin="switchery" data-color="#00897b" name="active"
                                               checked
                                               value="1" data-switchery="true" type="checkbox">
                                    </div>
                                    {{--<button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                        <div class="handle"></div>
                                    </button>--}}
                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('sliders.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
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
        $(document).ready(function () {
            $('.dropify').dropify();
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

        $('input[type=radio][name=offerType]').change(function() {

            if (this.value == 1) {
               $('.linkRow').removeClass('hidden');
               $('.categoryRow').addClass('hidden');
               $('.itemRow').addClass('hidden');
            }
            else if (this.value == 2) {
                $('.linkRow').addClass('hidden');
                $('.categoryRow').removeClass('hidden');
                $('.itemRow').addClass('hidden');
            }
            else if (this.value == 3){
                $('.linkRow').addClass('hidden');
                $('.categoryRow').addClass('hidden');
                $('.itemRow').removeClass('hidden');
            }else{
                $('.linkRow').addClass('hidden');
                $('.categoryRow').addClass('hidden');
                $('.itemRow').addClass('hidden');
            }
        });
    </script>
@endsection




{{--@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">السلايدر</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">السلايدر</a></li>
            <li class="breadcrumb-item active">إضافة سلايدر</li>
        </ol>
    </div>

    <div class="page-content">
        <form action="{{route('sliders.insert')}}" method="POST" enctype="multipart/form-data">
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
                    <!-- Panel Form Elements -->
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">إضافة سلايدر</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="text_ar" class="example-title">الاسم بالعربية</label>
                                        <input type="text" class="form-control round" id="text_ar" name="text_ar" value="">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="text_tr" class="example-title">الاسم بالتركية</label>
                                        <input type="text" class="form-control round" id="text_tr" name="text_tr" value="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Panel Form Elements -->

                    <div class="row row-lg">
                        <div class="col-md-6">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">الصورة بالعربية</h3>
                                </div>
                                <div class="panel-body container-fluid">
                                    <div class="row row-lg">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="file" name="image_ar" id="input-file-now" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h3 class="panel-title">الصورة بالتركية</h3>
                                </div>
                                <div class="panel-body container-fluid">
                                    <div class="row row-lg">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="file" name="image_tr" id="input-file-now" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-4">
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">التفعيل</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <!-- Example Default -->
                            <!-- Example Basic -->
                            <div class="form-group">
                                <input data-plugin="switchery" data-color="#00897b" name="active"
                                    checked
                                       value="1" data-switchery="true" type="checkbox">
                            </div>
                            <!-- End Example Basic -->

                        </div>
                    </div>
                    <!-- Panel Input Groups -->
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">نشر</h3>
                        </div>

                        <div class="panel-body container-fluid">
                            <!-- Example Default -->
                            <div class="mb-20">
                                <button type="submit" id="submit_sliders" name="submit_sliders" class="btn btn-block btn-primary">إضافة</button>
                                <a href="{{route('sliders.view')}}" class="btn btn-block btn-danger">رجوع</a>
                            </div>
                        </div>
                        <!-- End Panel Input Groups -->
                    </div>
                </div>


            </div>
        </form>
    </div>
@endsection--}}
