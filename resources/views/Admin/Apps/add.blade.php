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
                        <h1>{{trans('panel.addNewApps')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('apps.insert')}}" method="POST" enctype="multipart/form-data">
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
                                            <input type="text" class="form-control" id="nameAr" name="name" value="{{ old('name') }}" aria-describedby="nameHelp" placeholder="الإسم بالعربية">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.Logo')}}</h4>
                                            <div class="form-group">
                                                <input type="file" name="image" id="input-file-now" class="dropify" value=""
                                                       data-plugin="dropify" data-default-file=""/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.print_image')}}</h4>
                                            <div class="form-group">
                                                <input type="file" name="print_image" id="input-file-now" class="dropify" value=""
                                                       data-plugin="dropify" data-default-file=""/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h3>بيانات الإغلاق</h3>
                                <hr>
                                <div id="dynamic_field">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="upload-image">
                                                <h4>{{trans('panel.uplodeImage')}}</h4>
                                                <div class="form-group">
                                                    <input type="file" name="images[]" id="input-file-now"  value=""/>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="nameAr">{{trans('panel.Release')}}</label>
                                                <input type="text" class="form-control" id="nameAr" name="virsion[]" value="" aria-describedby="nameHelp" placeholder="الاصدار">
                                            </div>

                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="nameAr">{{trans('panel.link')}}</label>
                                                <input type="url" class="form-control" id="nameAr" name="link[]" value="" aria-describedby="nameHelp" placeholder="الرابط">
                                            </div>

                                        </div>
                                        <div class="col-2">
                                            <div class="activation">
                                                <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                                <div class="form-group">
                                                    <label class="switch toggle-switch">
                                                        <input @if(old('status') == 1) {{ "checked='checked'" }} @endif type="checkbox" name="status[]" >
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-1">
                                            <div class="form-group">
                                                <label for="delivery_price_after">{{trans("panel.action")}}</label>
                                                <button type="button" name="add" id="add" class="btn btn-success">{{trans("panel.Add")}}</button>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="location_times">{{trans('panel.location_times')}}</label>
                                            <select name="location_times" id="location_times" class="form-control">
                                                <option value="1" {{ old('location_times') == 1 ? 'selected' : '' }}>24</option>
                                                <option value="2" {{ old('location_times') == 2 ? 'selected' : '' }}>12</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                    <div class="form-group">
                                        <label class="switch toggle-switch">
                                            <input type="checkbox" name="active" checked>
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

            var i=1;
            $('#add').click(function(){
                i++;

                var im = '{{trans("panel.uplodeImage")}}';
                $('#dynamic_field').append('<div class="row" id="row_'+i+'">\n' +
                    '<div class="col-3">\n' +
                    '                                            <div class="upload-image">\n' +
                    '                                                <h4>'+im+'</h4>\n' +
                    '                                                <div class="form-group">\n' +
                    '                                                    <input type="file" name="images[]" id="input-file-now"  value=""/>\n' +
                    '                                                </div>\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '\n' +
                    '<div class="col-3">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="nameAr">{{trans("panel.Release" )}}</label>\n' +
                    '                                                <input type="text" class="form-control" id="nameAr" name="virsion[]" value="" aria-describedby="nameHelp" placeholder="{{trans("panel.Release" )}}">\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                        <div class="col-3">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="nameAr">{{trans("panel.link")}}</label>\n' +
                    '                                                <input type="url" class="form-control" id="nameAr" name="link[]" value="" aria-describedby="nameHelp" placeholder="{{trans("panel.link")}}">\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                        <div class="col-2">\n' +
                    '                                            <div class="activation">\n' +
                    '                                                <h4 class="mb-4">{{trans("panel.active")}}</h4>\n' +
                    '                                                <div class="form-group">\n' +
                    '                                                    <label class="switch toggle-switch">\n' +
                    '                                                        <input  type="checkbox" name="status[]" >\n' +
                    '                                                        <span class="slider round"></span>\n' +
                    '                                                    </label>\n' +
                    '                                                </div>\n' +
                    '                                            </div>\n' +
                    '                                        </div>' +
                    '                                        <div class="col-1">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="delivery_price_after">{{trans("panel.action")}}</label>\n' +
                    '                                                <button type="button" id="'+i+'" class="btn btn-danger bt-rm">{{trans("panel.delete")}}</button>\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                    </div>');
            });
            $(document).on('click', '.bt-rm', function(){
                var button_id = $(this).attr("id");
                $('#row_'+button_id+'').remove();
            });
        });

    </script>
@endsection
