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
                        <h1>{{trans('panel.SubcategoryUpdate')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('sub.category.update',[$data->id,$data->category_id])}}" method="POST" enctype="multipart/form-data">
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
                                            <input type="text" class="form-control" id="nameAr" name="name_ar" value="{{$data->name_ar}}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameArabic')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.nameTurkish')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="name_tr"  value="{{$data->name_tr}}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameTurkish')}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row hidden">
                                    <div class="col-6">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.imageArabic')}}({{trans('panel.big')}})</h4>
                                            <div class="form-group">

                                                <input type="file" name="image_ar" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->image_ar }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_ar }}" />
                                                <input type="hidden" name="old_image_ar"  value="{{ env('Upload_URL').$data->image_ar }}"   />

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.imageTurkish')}}({{trans('panel.big')}})</h4>
                                            <div class="form-group">

                                                <input type="file" name="image_tr" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->image_tr }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_tr }}" />
                                                <input type="hidden" name="old_image_tr"  value="{{ env('Upload_URL').$data->image_tr }}"   />

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row hidden">
                                    <div class="col-6">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.imageArabic')}}({{trans('panel.small')}})</h4>
                                            <div class="form-group">

                                                <input type="file" name="image_sm_ar" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->image_sm_ar }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_sm_ar }}" />
                                                <input type="hidden" name="old_image_sm_ar"  value="{{ env('Upload_URL').$data->image_sm_ar }}"   />

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.imageTurkish')}}({{trans('panel.small')}})</h4>
                                            <div class="form-group">
                                                <input type="file" name="image_sm_tr" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->image_sm_tr }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->image_sm_tr }}" />
                                                <input type="hidden" name="old_image_sm_tr"  value="{{ env('Upload_URL').$data->image_sm_tr }}"   />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="col">
{{--                                    <div class="form-group">--}}
{{--                                        <label for="category_id">{{trans('panel.selectCategory')}}</label>--}}
{{--                                        <select name="category_id" id="category_id" class="form-control">--}}
{{--                                            <option value="" disabled selected>{{ trans('panel.selectCategory') }}</option>--}}
{{--                                            @foreach($category as $cat)--}}
{{--                                                <option {{ $cat->id == $data->category_id ? 'selected' : '' }} value="{{ $cat->id }}">{{ $cat->name_ar }}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
                                    <div class="form-group">
                                        <label for="lang">{{trans('panel.language')}}</label>
                                        <select name="lang" id="lang" class="form-control">
                                            <option {{ $data->lang  == 0 ? 'selected' : '' }} value="0">{{trans('panel.all')}}</option>
                                            <option {{ $data->lang  == 1 ? 'selected' : '' }} value="1">{{trans('panel.arabic')}}</option>
                                            <option {{ $data->lang  == 2 ? 'selected' : '' }} value="2">{{trans('panel.turkish')}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('sub.category.view',$data->category_id)}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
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
