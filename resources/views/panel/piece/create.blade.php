@extends('panel.layouts.index',['sub_title' => 'القطع','is_active'=>'piece'])
@push('panel_css')
    {!! HTML::style('panel/css/jasny-bootstrap.min.css') !!}
    {!! HTML::style('panel/css/bootstrap-select.rtl.css') !!}
    {!! HTML::style('panel/css/summernote.css') !!}

    <style>
        .modal-backdrop {
            position: absolute !important;
        }
    </style>
@endpush

@section('main')
    <div class="container-portlet mt-4">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        @php
            $item = isset($item) ? $item: null;
        @endphp
        {!! Form::open(['method'=>isset($item) ? 'PUT' : 'POST', 'url'=> isset($item)? route('panel.piece.update',$item->id) : route('panel.piece.store')  , 'to'=> route('panel.piece.index') ,  'class'=>'form-horizontal','id'=>'form']) !!}
        <!--begin::Form-->
            <div class="row">
                <div class="col-md-8">

                    <!--begin::Portlet-->
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title">
                                    اضافة قطعة
                                </h3>
                            </div>
                        </div>

                        <div class="kt-portlet__body">

                            <div class="form-group row">
                                <label for="example-text-input" class="col-3 col-form-label">الإسم</label>
                                <div class="col-9">
                                    <input class="form-control" type="text" name="name"
                                           value="{{isset($item)?@$item->name:''}}" required>
                                </div>

                            </div>

                            <div class="form-group row">
                                <label for="example-text-input" class="col-3 col-form-label">وقت البداية</label>
                                <div class="col-9">
                                    <div class="input-group date">
                                        <input type="text" class="form-control datetimepicker" name="starts_at" readonly
                                               placeholder="قم بإختيار وقت البداية" id="kt_datetimepicker_2"/>
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i
                                                        class="la la-calendar-check-o glyphicon-th"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="example-text-input" class="col-3 col-form-label">وقت النهاية</label>
                                <div class="col-9">
                                    <div class="input-group date">
                                        <input type="text" class="form-control datetimepicker" name="ends_at" readonly
                                               placeholder="قم بإختيار وقت النهاية" id="kt2_datetimepicker_2"/>
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i
                                                        class="la la-calendar-check-o glyphicon-th"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label  class="col-3 col-form-label">نوع القطعة</label>
                                <div class="col-9">
                                    <select class="form-control kt-selectpicker" title="حدد نوع القطعة"
                                            id="pieceTypeSelect" name="type" required>
                                        <option value="1" {{isset($item)?@$item->piece_type == 1 ?'selected':'':''}}>
                                            منتجات
                                        </option>
                                        <option value="2" {{isset($item)?@$item->piece_type == 2 ?'selected':'':''}}>
                                            اعلانات
                                        </option>
                                    </select>
                                </div>

                            </div>


                            <div id="typeOfPiece">

                                <div class="form-group row">
                                    <label class="col-form-label col-3">طريقة العرض</label>
                                    <div class="col-9">
                                        <select class="form-control kt-selectpicker" required title="طريقة العرض" name="display_as">
                                            @if(@$item->piece_type == 1)
                                                {{--                                        <option value="1" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>1</option>--}}
                                                <option value="2" {{isset($item)?@$item->display_as == 2 ?'selected':'':''}}>
                                                    2
                                                </option>
                                                <option value="3" {{isset($item)?@$item->display_as == 3 ?'selected':'':''}}>
                                                    3
                                                </option>
                                                <option value="4" {{isset($item)?@$item->display_as == 4 ?'selected':'':''}}>
                                                    4
                                                </option>
                                            @else
                                                <option value="1" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>
                                                    1
                                                </option>
                                                <option value="2" {{isset($item)?@$item->display_as == 2 ?'selected':'':''}}>
                                                    2
                                                </option>
                                                <option value="3" {{isset($item)?@$item->display_as == 3 ?'selected':'':''}}>
                                                    3
                                                </option>
                                                {{--                                        <option value="4" {{isset($item)?@$item->display_as == 4 ?'selected':'':''}}>4</option>--}}
                                            @endif

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-3">القسم التابع له</label>
                                    <div class="col-9">
                                        <select class="form-control kt-selectpicker" required id="relatedSelect"
                                                title="القسم التابع له" name="related_to">
                                            <option value="1" {{isset($item)?@$item->related_to == 1 ?'selected':'':''}}>
                                                مجموعة
                                            </option>
                                            <option value="2" {{isset($item)?@$item->related_to == 2 ?'selected':'':''}}>
                                                قسم
                                            </option>
                                        </select>
                                    </div>

                                </div>
                                <div class="form-group row" id="items">

                                    @includeWhen(@$item->related_to==1,'panel.pieces.partials.group-loop')
                                    @includeWhen(@$item->related_to==2,'panel.pieces.partials.department-loop')
                                </div>
                            </div>

                            {{--<div class="form-group row">--}}
                                {{--<label class="col-3 col-form-label"> الظهور حسب اللغة </label>--}}
                                {{--<div class="col-9">--}}
                                    {{--<div class="kt-checkbox-list">--}}
                                        {{--{{dd()}}--}}
                                        {{--@foreach(locales2() as $key => $locale)--}}
                                        {{--<label for="{{$key}}_checkbox" class="kt-checkbox">--}}
                                        {{--<input id="{{$key}}_checkbox" name="available_locales[]" type="checkbox"--}}
                                        {{--value="{{$key}}"--}}
                                        {{--@if(array_contains_str(@$item->available_locales,$key) || (!isset($item->available_locales) && $key == get_current_locale())) checked @endif >--}}
                                        {{--{{ __('translate.'.$key) }}--}}
                                        {{--<span></span>--}}
                                        {{--</label>--}}
                                        {{--@endforeach--}}
                                    {{--</div>--}}
                                    {{--<span class="form-text text-muted">إذا لم تقم بتحديد لغة ستكون اللغة الإفتراضية للظهور هي العربية</span>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                            {{--<div class="form-group row">--}}
                                {{--<label class="col-3 col-form-label"> الظهور حسب بيئة العمل </label>--}}
                                {{--<div class="col-9">--}}
                                    {{--<div class="kt-checkbox-list">--}}
                                        {{--<label for="web_checkbox" class="kt-checkbox">--}}
                                        {{--<input id="web_checkbox" name="auth_type[]" type="checkbox"--}}
                                        {{--value="web"--}}
                                        {{--@if(array_contains_str(@$item->auth_type,'web') || (!isset($item->auth_type))) checked @endif >--}}
                                        {{--Web--}}
                                        {{--<span></span>--}}
                                        {{--</label>--}}

                                        {{--<label for="api_checkbox" class="kt-checkbox">--}}
                                        {{--<input id="api_checkbox" name="auth_type[]" type="checkbox"--}}
                                        {{--value="api"--}}
                                        {{--@if(array_contains_str(@$item->auth_type,'api')) checked @endif >--}}
                                        {{--Mobile--}}
                                        {{--<span></span>--}}
                                        {{--</label>--}}
                                    {{--</div>--}}
                                    {{--<span class="form-text text-muted">إذا لم تقم بتحديد نوع بيئة العمل ستكون القيمة الإفتراضية هي WEB</span>--}}
                                {{--</div>--}}
                            {{--</div>--}}


                            {{--<div class="form-group row">--}}
                                {{--<label class="col-form-label col-lg-2 col-sm-12">الظهور حسب الجنس</label>--}}
                                {{--<div class="col-lg-4 col-md-9 col-sm-12">--}}
                                    {{--<select class="form-control kt-selectpicker" title="" name="available_gender"--}}
                                            {{--required>--}}
                                        {{--<option value="0" {{isset($item)?@$item->available_gender == 0 ?'selected':'':''}}>--}}
                                            {{--نسائي--}}
                                        {{--</option>--}}
                                        {{--<option value="1" {{isset($item)?@$item->available_gender == 1 ?'selected':'':''}}>--}}
                                            {{--رجالي--}}
                                        {{--</option>--}}
                                        {{--<option value="2" {{isset($item)?@$item->available_gender == 2 ?'selected':'':''}}>--}}
                                            {{--الظهور للجنسين--}}
                                        {{--</option>--}}
                                    {{--</select>--}}
                                {{--</div>--}}

                            {{--</div>--}}


                        </div>

                        <!--end::Portlet-->
                    </div>
                </div>
                <div class="col-md-4">

                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title">
                                    الإجراءات
                                </h3>
                            </div>
                        </div>
                        <div class="kt-portlet__body">
                            <div class="kt-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" id="m_login_signin_submit" class="btn btn-success w-100">
                                            حفظ
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group kt-form__group">
                        <label for="exampleSelect1">حدد اللغة</label>
                        <select class="form-control m-input" name="lang" id="exampleSelect1">
                            @foreach(locales() as $lang=>$lang_name)
                                <option {{isset($_GET['lang'])&&$_GET['lang']==$lang?'selected':''}} value="{{$lang}}">{{__('panel.'.$lang)}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!--end::Portlet-->
                </div>

            </div>
            {!! Form::close() !!}

        </div>
    </div>
@stop
@push('panel_js')
    {!! HTML::script('panel/js/jasny-bootstrap.min.js') !!}
    {!! HTML::script('panel/js/jasny.js') !!}
    {!! HTML::script('panel/js/bootstrap-select.js') !!}

    <script src="{{asset('panel/js/post.js')}}"></script>
    <script>

        $(document).on('change', '#exampleSelect1', function () {
            var route = "{{url()->current()}}";
            var lang = $(this).val();
            // alert(lang);
            $.ajax({
                type: 'GET',
                url: route,
                data: {'lang': lang},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    location.href = route + '?lang=' + lang;
                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        })
        $(document).on('change', '#relatedSelect', function () {
            var route = "{{url()->current()}}";
            var related = $(this).val();
            // alert(lang);
            $.ajax({
                type: 'GET',
                url: route,
                data: {related},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    // location.href = route + '?lang=' + lang;
                    $('#items').html(data.html);
                    $('.kt-selectpicker').selectpicker();

                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        })
        $(document).on('change', '#relatedAdsSelect', function () {
            var route = "{{url()->current()}}";
            var related = $(this).val();
            var relatedItem = $(this).data('item');
            // alert(lang);
            $.ajax({
                type: 'GET',
                url: route,
                data: {related},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    // location.href = route + '?lang=' + lang;
                    $('#items' + relatedItem).html(data.html);
                    $('.kt-selectpicker').selectpicker();

                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        })
        $(document).on('change', '#pieceTypeSelect', function () {
            var route = "{{url()->current()}}";
            var type = $(this).val();
            // alert(lang);
            $.ajax({
                type: 'GET',
                url: route,
                data: {type},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    // location.href = route + '?lang=' + lang;
                    $('#typeOfPiece').html(data.html);
                    $('.kt-selectpicker').selectpicker();

                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        })
        $(document).on('change', '#AdsDisplaySelect', function () {
            var route = "{{url()->current()}}";
            var adsCount = $(this).val();
            var type = $('#pieceTypeSelect').val();
            // alert(lang);
            $.ajax({
                type: 'GET',
                url: route,
                data: {adsCount, type},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    // location.href = route + '?lang=' + lang;
                    $('#typeOfPiece').html(data.html);
                    $('.kt-selectpicker').selectpicker();

                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        })
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"
            integrity="sha256-5YmaxAwMjIpMrVlK84Y/+NjCpKnFYa8bWWBbUHSBGfU=" crossorigin="anonymous"></script>

    <script>
        $('.datetimepicker').datetimepicker();
        $('.kt-selectpicker').selectpicker();
    </script>



@endpush
