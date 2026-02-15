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
                        <h1>{{trans('panel.EditNewApps')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('slider.apps.update',$data->id)}}" method="POST" enctype="multipart/form-data">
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

                                            <input type="file" name="p_image" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->p_image }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->p_image }}" />
                                            <input type="hidden" name="old_p_image"  value="{{ env('Upload_URL').$data->p_image }}"   />

                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">

                                            <input type="file" name="s_image" id="input-file-now1" class="dropify" value="{{ env('Upload_URL').$data->s_image }}"  data-plugin="dropify" data-default-file="{{ env('Upload_URL').$data->s_image }}" />
                                            <input type="hidden" name="old_s_image"  value="{{ env('Upload_URL').$data->s_image }}"   />


                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="col-md-4">
                                
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                    <div class="form-group">
                                        <label class="switch toggle-switch">
                                            <input type="checkbox" name="active" {{ $data->active == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                    {{--<button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                        <div class="handle"></div>
                                    </button>--}}
                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('apps.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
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
    <!-- CK Editor -->
    <script src="https://cdn.ckeditor.com/4.7.3/full/ckeditor.js"></script>
    <script>
        $(document).ready(function () {
            $('.dropify').dropify();
            $('.cke').each(function () {
                CKEDITOR.replace(this.id, {
                    contentsLangDirection: 'rtl',
                    language: 'ar',
                    contentsCss: "{{asset('assets/css/editor.css')}}')}}",
                });

            });
            $('select').select2({
                placeholder: 'Select an option'
            });
        });
    </script>
@endsection
