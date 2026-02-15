@extends('layouts.new_layout_admin')
@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
@endsection
@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.slider/editImage')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('sliders.update',$data->id)}}" method="POST" enctype="multipart/form-data">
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
                                            <input type="text" class="form-control" id="nameAr" name="text_ar" value="{{$data->text_ar}}" aria-describedby="nameHelp" placeholder="الإسم بالعربية">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.nameTurkish')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="text_tr"  value="{{$data->text_tr}}" aria-describedby="nameHelp" placeholder="الإسم بالتركية">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="upload-image">
                                            <label for="input-file-now">{{trans('panel.imageArabic')}}</label>
                                            <div class="form-group">
                                                <input type="file" name="image_ar" id="input-file-now" class="dropify" value="{{ env('Upload_URL').$data->image_ar }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_ar }}" />
                                                <input type="hidden" name="old_image_ar"  value="{{ env('Upload_URL').$data->image_ar }}"   />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="upload-image">
                                            <label for="input-file-now1">{{trans('panel.imageTurkish')}}</label>
                                            <div class="form-group">
                                                <input type="file" name="image_tr" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->image_tr }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_tr }}" />
                                                <input type="hidden" name="old_image_tr"  value="{{ env('Upload_URL').$data->image_tr }}"   />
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
                                               @if($data->active == 1) {{ "checked='checked'" }} @endif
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
    </script>
@endsection




{{--@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">السلايدر</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">السلايدر</a></li>
            <li class="breadcrumb-item active">تعديل سلايدر</li>
        </ol>
    </div>
    <div class="page-content">
        <form action="{{route('sliders.update',$data->id)}}" method="POST" enctype="multipart/form-data">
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
                            <h3 class="panel-title">تعديل سلايدر</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="text_ar" class="example-title">الاسم بالعربية</label>
                                        <input type="text" class="form-control round" id="text_ar" name="text_ar" value="{{$data->text_ar}}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="text_tr" class="example-title">الاسم بالتركية</label>
                                        <input type="text" class="form-control round" id="text_tr" name="text_tr" value="{{$data->text_tr}}">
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
                                                <input type="file" name="image_ar" id="input-file-now" class="dropify" value="{{ env('Upload_URL').$data->image_ar }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_ar }}" />
                                                <input type="hidden" name="old_image_ar"  value="{{ env('Upload_URL').$data->image_ar }}"   />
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
                                                <input type="file" name="image_tr" id="input-file-now" class="dropify" value="{{ env('Upload_URL').$data->image_tr }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_tr }}" />
                                                <input type="hidden" name="old_image_tr"  value="{{ env('Upload_URL').$data->image_tr }}"   />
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
                                    @if($data->active == 1) {{ "checked='checked'" }} @endif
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
                                <button type="submit" id="submit_sliders" name="submit_sliders" class="btn btn-block btn-primary">تعديل</button>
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
