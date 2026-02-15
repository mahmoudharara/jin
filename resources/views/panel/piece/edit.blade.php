@extends('panel.layouts.index',['sub_title' => 'القطع','is_active'=>'pieces'])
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

    <!--begin::Form-->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    @php
        $item = isset($item) ? $item: null;
    @endphp
    {!! Form::open(['method'=>isset($item) ? 'PUT' : 'POST', 'url'=> url()->current() , 'to'=> route('panel.pieces.all.index') ,  'class'=>'form-horizontal','id'=>'form']) !!}
    <!--begin::Form-->
        <div class="row">
            <div class="col-md-8">

                <!--begin::Portlet-->
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                تعديل قطعة
                            </h3>
                        </div>
                    </div>

                    <div class="kt-portlet__body">

                        <div class="form-group row">
                            <label for="example-text-input" class="col-2 col-form-label">الإسم</label>
                            <div class="col-6">
                                {{--<input class="form-control" type="text" name="name_{{$key}}"--}}
                                       {{--value="{{isset($item)?@$item->translate($key)->name:''}}" required>--}}

                                <input class="form-control" type="text" name="name_ar"
                                       value="{{isset($item)?@$item->translate('ar')->name:''}}" required>
                            </div>

                        </div>



                        <div class="form-group row">
                            <label class="col-form-label col-lg-2 col-sm-12">نوع القطعة</label>
                            <div class="col-lg-4 col-md-9 col-sm-12">
                                <select class="form-control kt-selectpicker" title="حدد نوع القطعة" id="pieceTypeSelect" name="piece_type" required>
                                    <option value="1" {{isset($item)?@$item->piece_type == 1 ?'selected':'':''}}>منتجات
                                    </option>
                                    <option value="2" {{isset($item)?@$item->piece_type == 2 ?'selected':'':''}}>اعلانات
                                    </option>
                                </select>
                            </div>

                        </div>
                        <div id="typeOfPiece">

                            <div class="form-group row">
                                <label class="col-form-label col-lg-2 col-sm-12">طريقة العرض</label>
                                <div class="col-lg-4 col-md-9 col-sm-12">
                                    <select class="form-control kt-selectpicker" id="AdsDisplaySelect" title="طريقة العرض" name="display_as">
                                        <option value="1" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>1</option>
                                        <option value="2" {{isset($item)?@$item->display_as == 2 ?'selected':'':''}}>2</option>
                                        <option value="3" {{isset($item)?@$item->display_as == 3 ?'selected':'':''}}>3</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            @foreach($item->items as $key=>$img)
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-2 col-form-label">صورة الإعلان</label>
                                    <div class="col-6">
                                        <input class="form-control" type="file" name="images[]"
                                               value="" >
                                        <input class="form-control" type="text" name="imagesOld[]"
                                               value="{{$img->image}}" hidden>
                                    </div>
                                    <img src="{{image_url($img->image,'50x50')}}">

                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-lg-2 col-sm-12">القسم التابع له</label>
                                    <div class="col-lg-4 col-md-9 col-sm-12">
                                        <select class="form-control kt-selectpicker" data-item="{{$key}}" id="relatedAdsSelect" title="القسم التابع له" name="related_to[]">
                                            <option value="1" {{isset($img->group_id) ?'selected':''}}>مجموعة</option>
                                            <option value="2" {{isset($img->department_id) ?'selected':''}}>قسم</option>
                                            <option value="3" {{isset($img->link) || (!$img->group_id && !$img->department_id ) ?'selected':''}}>رابط خارجي</option>
                                        </select>
                                    </div>

                                </div>


                                <div class="form-group row" id="items{{$key}}">
                                    @includeWhen(isset($img->group_id),'panel.pieces.partials.group-loop',['value'=>$img->group_id])
                                    @includeWhen(isset($img->department_id),'panel.pieces.partials.department-loop',['value'=>$img->department_id])
                                    @includeWhen(isset($img->link)|| (!$img->group_id && !$img->department_id ),'panel.pieces.partials.link',['value'=>$img->link])

                                </div>

                                <hr>

                            @endforeach

                            <div class="form-group row">
                                <label class="col-3 col-form-label"> الظهور حسب اللغة </label>
                                <div class="col-9">
                                    <div class="kt-checkbox-list">
                                        {{--{{dd()}}--}}
                                        @foreach(locales2() as $key => $locale)
                                            <label for="{{$key}}_checkbox" class="kt-checkbox">
                                                <input id="{{$key}}_checkbox" name="available_locales[]" type="checkbox"
                                                       value="{{$key}}"
                                                       @if(array_contains_str(@$item->available_locales,$key) || (!isset($item->available_locales) && $key == get_current_locale())) checked @endif >
                                                {{ __('translate.'.$key) }}
                                                <span></span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <span class="form-text text-muted">إذا لم تقم بتحديد لغة ستكون اللغة الإفتراضية للظهور هي العربية</span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-3 col-form-label"> الظهور حسب بيئة العمل </label>
                                <div class="col-9">
                                    <div class="kt-checkbox-list">
                                        <label for="web_checkbox" class="kt-checkbox">
                                            <input id="web_checkbox" name="auth_type[]" type="checkbox"
                                                   value="web"
                                                   @if(array_contains_str(@$item->auth_type,'web') || (!isset($item->auth_type))) checked @endif >
                                            Web
                                            <span></span>
                                        </label>

                                        <label for="api_checkbox" class="kt-checkbox">
                                            <input id="api_checkbox" name="auth_type[]" type="checkbox"
                                                   value="api"
                                                   @if(array_contains_str(@$item->auth_type,'api')) checked @endif >
                                            Mobile
                                            <span></span>
                                        </label>
                                    </div>
                                    <span class="form-text text-muted">إذا لم تقم بتحديد نوع بيئة العمل ستكون القيمة الإفتراضية هي WEB</span>
                                </div>
                            </div>

                        </div>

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
                            <option
                                    {{isset($_GET['lang'])&&$_GET['lang']==$lang?'selected':''}}  value="{{$lang}}">{{__('translate.'.$lang)}}</option>
                        @endforeach
                    </select>
                </div>

                <!--end::Portlet-->
            </div>

        </div>
        {!! Form::close() !!}

    </div>

    <!-- end:: Content -->
    <!--end::Form-->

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
                    $('#items'+relatedItem).html(data.html);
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
                data: {adsCount,type},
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
    <script>
        $('.kt-selectpicker').selectpicker();
    </script>



@endpush
