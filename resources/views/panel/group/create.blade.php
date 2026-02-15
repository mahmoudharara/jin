@extends('panel.layouts.index',['sub_title' => trans('panel.GroupManagement'),'is_active'=>'group'])
@section('main')
    @push('panel_css')
        <link href="{{asset('panel/css/prettyPhoto.css')}}" rel="stylesheet">
        <link href="{{asset('panel/css/jasny-bootstrap.min.css')}}" rel="stylesheet">
    @endpush
    <!--begin::Form-->
    @php
        $item = isset($item) ? $item: null;
    @endphp

    <div class="container-portlet mt-4">
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        {!! Form::open(['method'=>isset($item) ? 'PUT' : 'POST', 'url'=> isset($item)? route('panel.group.update',$item->id) : route('panel.group.store') , 'to'=> url()->current() ,  'class'=>'form-horizontal','id'=>'form','files'=>true]) !!}
        <!--begin::Form-->
            <div class="row">
                <div class="col-md-8">

                    <!--begin::Portlet-->

                    <div class="row">

                        <div class="kt-portlet kt-portlet--tabs">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        المجموعات
                                    </h3>
                                </div>
                                <div class="kt-portlet__head-toolbar">
                                    <ul class="nav nav-tabs nav-tabs-line nav-tabs-line-right" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab"
                                               href="#kt_portlet_base_demo_1_tab_content" role="tab"
                                               aria-selected="true">
                                                <i class="flaticon-multimedia"></i> البيانات الأساسية
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a @if(!isset($item)) disabled @endif class="nav-link" data-toggle="tab"
                                               href="#kt_portlet_base_demo_2_tab_content" role="tab"
                                               aria-selected="false">
                                                <i class="flaticon-cogwheel-2"></i> إدارة المنتجات
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="kt_portlet_base_demo_1_tab_content"
                                         role="tabpanel">
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-3 col-form-label">الإسم</label>
                                            <div class="col-9">
                                                <input class="form-control" type="text" placeholder="إسم المجموعة"
                                                       required
                                                       name="name"
                                                       value="{{isset($item)?@$item->name:''}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-3 col-form-label">
                                                <label class="kt-checkbox">
                                                    <input {{(isset($item)&&$item->has_offer)?'checked':''}} type="checkbox"
                                                           id="has_offer" name="has_offer"
                                                           value="1">هل المجموعة عرض؟
                                                    <span></span>
                                                </label>
                                            </div>
                                            <div class="col-9">
                                                <input class="form-control" id="offer_price" type="number"
                                                       placeholder="نسية الجصم"
                                                       required
                                                       name="discount"
                                                       {{(isset($item)&&$item->has_offer)?'':'disabled'}}  value="{{isset($item)?@$item->discount:''}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-3 col-form-label">وصف
                                                العرض</label>
                                            <div class="col-9">
                                                <input class="form-control"
                                                       {{(isset($item)&&$item->has_offer) ?'':'disabled'}}  id="offer_caption"
                                                       type="text" placeholder="وصف العرض"
                                                       name="offer_name"
                                                       value="{{isset($item)?@$item->offer_name:''}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="kt_portlet_base_demo_2_tab_content" role="tabpanel">
                                        @if(isset($item))
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-6">

                                                            <button type="button"
                                                                    data-url="{{route('panel.group.product',$item->id)}}"
                                                                    class="btn btn-outline-success addToGroup">
                                                                <i class="la la-cart-plus"></i> إضافة
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="kt-portlet__body kt-portlet__body--fit">

                                                        <!--begin: Datatable -->
                                                        <div class="kt-datatable" id="ajax_data"></div>

                                                        <!--end: Datatable -->
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    @include('panel.group.partials.product-draggable',['products'=>$item->items])
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{--<div class="kt-portlet">--}}
                        {{--<div class="kt-portlet__head">--}}
                        {{--<div class="kt-portlet__head-label">--}}
                        {{--<h3 class="kt-portlet__head-title">--}}
                        {{--المجموعات--}}
                        {{--</h3>--}}
                        {{--</div>--}}
                        {{--</div>--}}

                        {{--<div class="kt-portlet__body">--}}

                        {{--<div class="form-group row">--}}
                        {{--<label for="example-text-input" class="col-3 col-form-label">الإسم</label>--}}
                        {{--<div class="col-9">--}}
                        {{--<input class="form-control" type="text" placeholder="إسم المجموعة" required--}}
                        {{--name="name"--}}
                        {{--value="{{isset($item)?@$item->name:''}}">--}}
                        {{--</div>--}}
                        {{--</div>--}}
                        {{--<div class="form-group row">--}}
                        {{--<div class="col-3 col-form-label">--}}
                        {{--<label class="kt-checkbox">--}}
                        {{--<input {{(isset($item)&&$item->has_offer)?'checked':''}} type="checkbox"--}}
                        {{--id="has_offer" name="has_offer"--}}
                        {{--value="1">هل المجموعة عرض؟--}}
                        {{--<span></span>--}}
                        {{--</label>--}}
                        {{--</div>--}}
                        {{--<div class="col-9">--}}
                        {{--<input class="form-control" id="offer_price" type="number"--}}
                        {{--placeholder="نسية الجصم"--}}
                        {{--required--}}
                        {{--name="discount"--}}
                        {{--{{(isset($item)&&$item->has_offer)?'':'disabled'}}  value="{{isset($item)?@$item->discount:''}}">--}}
                        {{--</div>--}}
                        {{--</div>--}}
                        {{--<div class="form-group row">--}}
                        {{--<label for="example-text-input" class="col-3 col-form-label">وصف العرض</label>--}}
                        {{--<div class="col-9">--}}
                        {{--<input class="form-control"--}}
                        {{--{{(isset($item)&&$item->has_offer) ?'':'disabled'}}  id="offer_caption"--}}
                        {{--type="text" placeholder="وصف العرض"--}}
                        {{--name="offer_name"--}}
                        {{--value="{{isset($item)?@$item->offer_name:''}}">--}}
                        {{--</div>--}}
                        {{--</div>--}}
                        {{--</div>--}}
                        {{--</div>--}}
                    </div>
                    <!--end::Portlet-->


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
                    <input type="hidden" name="image" id="image" value="{{isset($item)?@$item->image:''}}">
                    <div class="kt-portlet">
                        <div class="kt-portlet__head">
                            <div class="kt-portlet__head-label">
                                <h3 class="kt-portlet__head-title">
                                    صورة البانر
                                </h3>
                            </div>
                        </div>
                        <label for="example-text-input" class="  col-form-label">االمقاس المثالي (300 * 1110)</label>
                        <div class="kt-portlet__body">
                            <form id="single" action="{{csrf_token()}}">
                                <div class="fileinput fileinput-new" style="width: 100%;" data-provides="fileinput">
                                    <div id="jasny_progress" class="progress hidden bg-transparent">
                                        <div id="jasny_percent"
                                             class="progress-bar progress-bar-striped progress-bar-animated  bg-success"
                                             role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="fileinput-new thumbnail"
                                         style="width: 250px; height: 250px;max-width:250px; max-height:250px">
                                        <img src="{{isset($item)&& isset($item->image)?image_url($item->image):'' }}"
                                             data-src="holder.js/100%x100%" alt="">
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 400px;
 max-height: 300px;"></div>
                                    <div>
                                <span class="btn btn-default btn-file" style="width: 100%">
                                    <span class="fileinput-new">إختيار صورة</span>
                                    <span class="fileinput-exists">تغيير الصورة</span>
                                    <input type="file" class="fileupload">
                                </span>
                                    </div>
                                </div>
                            </form>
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
        <!-- end:: Content -->
    </div>

    @push('panel_js')
        {!! HTML::script('panel/js/jasny-bootstrap.min.js') !!}
        {!! HTML::script('panel/js/jasny.js') !!}
        <script src="{{asset('panel/js/post.js')}}"></script>
        {{--    <script src="{{asset('/panel/js/summernote.js')}}"></script>--}}
        <script>
            $(document).on('change', '#exampleSelect1', function () {
                var route = "{{url()->current()}}";
                var lang = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: route,
                    data: {'lang': lang},
                    success: function (data) {
                        location.href = route + '?lang=' + lang;

                    }
                }).fail(function (jqXhr) {
                }).always(function () {
                });
            })
        </script>
        <script>

            $(document).on('change', '#has_offer', function () {
                if ($(this).is(':checked')) {
                    $('#offer_price').removeAttr('disabled');
                    $('#offer_caption').removeAttr('disabled');
                    // $('#offer_price').val('');
                    // $('#offer_caption').val('');
                } else {
                    $('#offer_price').attr('disabled', true);
                    $('#offer_caption').attr('disabled', true);
                    // $('#offer_price').val('');
                    // $('#offer_caption').val('');

                }
            })
        </script>
        <script src="{{asset('panel\js\data_table.js')}}"></script>

        <script>
            $(document).on('change', '#categorySelect', function () {
                var category = $(this).val();
                tbl.search(category, 'model');
                var route = "";
                $.ajax({
                    type: 'GET',
                    url: route,
                    data: {category},
                    // contentType: false,
                    // processData: false,
                    success: function (data) {
                        // location.href = route + '?lang=' + lang;
                        if (data.status) {
                            $('#ajx').html(data.html);
                            $('.kt-selectpicker').selectpicker();
                        }
                    }
                }).fail(function (jqXhr) {
                }).always(function () {
                });
                window.model = category;
            });
        </script>
        <script>
            $(document).on('change', '#brands', function () {
                var brands = $(this).val();
                tbl.search(brands, 'brands');
                window.model = $('#categorySelect').val();
            });
        </script>
        <script>
            window.data_url = '{{route('panel.items.all.data')}}';
            window.columns = [
                {
                    field: 'id',
                    title: '',
                    width: 10,
                    sortable: false,
                    // type: 'number',
                    selector: {class: 'kt-checkbox--solid', name: 'rr'},
                    textAlign: 'left',
                },
                {
                    field: 'name_ar',
                    title: '{{trans("panel.itemName" )}}',
                    // sortable: 'asc',
                    width: 160,
                    selector: false,
                    textAlign: 'left',
                    template: function (data) {
                        return data.name_ar;
                    }
                },
            ];

            window.rows = {
                afterTemplate: function (row, data, index) {
                    if (data.read_at) {
                        $(row).addClass('readed');
                    }
                }

            }


        </script>
        <!--begin::Page Vendors(used by this page) -->
        <script src="{{asset('panel/js/jquery-ui.bundle.js')}}" type="text/javascript"></script>

        <!--end::Page Vendors -->

        <!--begin::Page Scripts(used by this page) -->
        <script src="{{asset('panel/js/draggable.js')}}" type="text/javascript"></script>

        <!--end::Page Scripts -->

        <script>
            $(document).on('click', '.addToGroupOld', function () {

                var checkedItems = [];
                var ids = [];
                var url = $(this).data('url');
                var model = $('#categorySelect').val();

                // console.log(model);
                checkedItems = tbl.getSelectedRecords();
                $.each(checkedItems, function () {
                    ids.push($(this).find('input').val());
                });
                // checkedNames.splice(0, 1);
                if (checkedItems.length != 0) {
                    swal.fire({
                        title: 'هل أنت متأكد من إضافة العناصر المحددة ؟ ',
                        type: 'warning',
                        showCancelButton: true,
                        cancelButtonText: 'الغاء',
                        confirmButtonText: 'تأكيد '
                    }).then(function (result) {
                        if (result.value) {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                url: url,
                                method: 'post',
                                type: 'json',
                                data: {items: ids, model},
                                success: function (response) {
                                    if (response.status) {
                                        customSweetAlert(
                                            'success',
                                            response.message,
                                            response.item,
                                            function (event) {
                                                tbl.reload()
                                            }
                                        );
                                    } else {
                                        customSweetAlert(
                                            'error',
                                            response.message,
                                            response.errors_object
                                        );
                                    }
                                },
                                error: function (response) {
                                    errorCustomSweet();
                                }
                            });

                        }
                    });


                } else {
                    swal.fire({
                        title: 'الرجاء اختيار حقل على الاقل  ',
                        type: 'error',
                        showCancelButton: false,
                        confirmButtonText: 'اغلاق ',
                        dismiss: false
                    }).then(function (result) {

                    });
                }

            });

            @if(isset($item->products))
                window.products = jQuery.parseJSON('{!! json_encode(@$item->products()->pluck('product_id')) !!}');
            window.models = jQuery.parseJSON('{!! json_encode(@$item->products()->pluck('model_num')) !!}');
            @else
                window.products = [];
            window.models = [];
            @endif

            $(document).on('click', '.addToGroup', function () {

                var checkedItems = [];
                var ids = [];
                var models = [];
                var url = $(this).data('url');
                var model = $('#categorySelect').val();

                // console.log(model);
                checkedItems = tbl.getSelectedRecords();
                $.each(checkedItems, function () {
                    console.log($(this).find('span').text());
                    $('#kt_sortable_portlets').append('' +
                        '    <div class="col-lg-12 col-all">' +
                        '        <!--begin::Portlet-->' +
                        '        <div class="kt-portlet kt-portlet--mobile kt-portlet--sortable">' +
                        '            <div class="kt-portlet__head">' +
                        '                <div class="kt-portlet__head-label">' +
                        '                    <h3 class="kt-portlet__head-title">' +
                        $(this).find('span').text() +
                        '                    </h3>' +
                        '                    <input hidden name="items[]" value="' + $(this).find('input').val() + '">' +
                        '                </div>' +
                        '                <div class="kt-portlet__head-toolbar">' +
                        '                    <div class="kt-portlet__head-group">' +
                        '                        <a href="#" class="btn btn-sm btn-icon btn-clean btn-icon-md deleteItem"><i class="la la-close"></i></a>' +
                        '                    </div>' +
                        '                </div>' +
                        '            </div>' +
                        '        </div>' +
                        '    </div>');
                    window.products.push($(this).find('input').val());
                    window.models.push(window.model);
                });
                // checkedNames.splice(0, 1);
                if (checkedItems.length != 0) {
                    $.each(checkedItems, function () {

                    });
                    // window.products=ids;
                    // window.models=models;
                    // form.submit();
                    // console.log(window.products);
                } else {
                    swal.fire({
                        title: 'الرجاء اختيار حقل على الاقل  ',
                        type: 'error',
                        showCancelButton: false,
                        confirmButtonText: 'اغلاق ',
                        dismiss: false
                    }).then(function (result) {

                    });
                }

            });

            $(document).on('click', '.deleteItem', function (e) {
                e.preventDefault();
                console.log($(this).closest('.col-all'));
                $(this).closest('.col-all').remove();
            });
        </script>
    @endpush


@stop
