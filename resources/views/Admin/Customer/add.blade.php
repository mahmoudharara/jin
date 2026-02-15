@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{trans('panel.features')}}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">{{trans('panel.main')}}</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">{{trans('panel.features')}}</a></li>
            <li class="breadcrumb-item active">{{trans('panel.addNewFeature')}}</li>
        </ol>
    </div>

    <div class="page-content">
        <form action="{{route('features.insert')}}" method="POST" enctype="multipart/form-data">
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
                            <h3 class="panel-title">{{trans('panel.addNewFeature')}}</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name_ar" class="example-title">{{trans('panel.nameArabic')}}</label>
                                        <input type="text" class="form-control round" id="name_ar" name="name_ar" value="">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name_tr" class="example-title">{{trans('panel.nameTurkish')}}</label>
                                        <input type="text" class="form-control round" id="name_tr" name="name_tr" value="">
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
                                    <h3 class="panel-title">{{trans('panel.imageArabic')}}</h3>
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
                                    <h3 class="panel-title">{{trans('panel.imageTurkish')}}</h3>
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
                            <h3 class="panel-title">{{trans('panel.active')}}</h3>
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
                            <h3 class="panel-title">{{trans('panel.send')}}</h3>
                        </div>

                        <div class="panel-body container-fluid">
                            <!-- Example Default -->
                            <div class="mb-20">
                                <button type="submit" id="submit_features" name="submit_features" class="btn btn-block btn-primary">إضافة</button>
                                <a href="{{route('features.view')}}" class="btn btn-block btn-danger">{{trans('panel.back')}}</a>
                            </div>
                        </div>
                        <!-- End Panel Input Groups -->
                    </div>
                </div>


            </div>
        </form>
    </div>
@endsection
