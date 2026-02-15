@extends('layouts.new_layout_admin')

@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>اضاقة ملف اسعار مناظق جديد</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('uplode-item.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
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
                                            <label for="location_id">{{trans('panel.SelectedLocation')}}</label>
                                            <select name="location_id" id="location_id" class="form-control">
                                                <option value="0" selected disabled>{{trans('panel.SelectedLocation')}}</option>
                                                @foreach($locations as $location)
                                                    <option {{ old('location_id')  == $location->id ? 'selected' : '' }} value="{{ $location->id }}">{{ $location->name_ar }}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="upload-image">
                                            <h4>ملف الاسعار</h4>
                                            <div class="form-group">
                                                <input type="file" name="file" id="input-file-now" class="dropify" value=""  data-plugin="dropify" data-default-file="" />
                                            </div>
                                        </div>
                                    </div>

                                </div>



                            </div>
                            <div class="col-md-4">
                                <div class="activation mt-5">

                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
{{--                                    <a href="{{route('units.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>--}}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection

