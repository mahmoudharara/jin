@extends('panel.layouts.index',['sub_title' => 'القطع','is_active'=>'pieces'])
@section('main')
    @push('panel_css')
    @endpush
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        القطع
                    </h3>

                </div>
                <a href="{{route('panel.piece.create')}}" class="btn btn-brand btn-elevate btn-icon-sm">
                    <i class="la la-plus"></i>
                    إضافة جديد </a>
            </div>
            {!! Form::open(['method'=>'POST', 'url'=> url()->current() , 'to'=> url()->current() ,  'class'=>'form-horizontal','id'=>'form']) !!}

            <div class="kt-portlet__body pb-0">
                <div class="kt-form kt-form--label-right kt-margin-t-20 kt-margin-b-10">
                    <div class="row align-items-center">
                        <div class="col-lg-8 ">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <button type="submit" id="m_login_signin_submit"
                                                class="btn btn-info btn-elevate btn-icon-sm">حفظ الترتيب
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <div class="kt-portlet__body kt-portlet__body--fit px-4">

                <!--begin: Datatable -->
                <div class="row" id="kt_sortable_portlets">
                    @foreach($pieces as $piece)
                        <div class="col-lg-12 col-all">

                            <!--begin::Portlet-->
                            <div class="kt-portlet kt-portlet--mobile kt-portlet--sortable">
                                <div class="kt-portlet__head">
                                    <div class="kt-portlet__head-label">
                                        <h3 class="kt-portlet__head-title">
                                            {{@$piece->name??''}}
                                        </h3>
                                        <input hidden value="{{$piece->id}}" name="pieces[]">
                                    </div>
                                    <div class="kt-portlet__head-toolbar">
                                        <div class="kt-portlet__head-group">
                                            <a href="{{route('panel.pieces.edit.index',$piece->id)}}"
                                               class="btn btn-sm btn-icon btn-clean btn-icon-md "><i
                                                        class="la la-edit"></i></a>
                                            <a href="javascript:;"
                                               data-url="{{route('panel.pieces.delete',$piece->id)}}"
                                               class="btn btn-sm btn-icon btn-clean btn-icon-md delete2"><i
                                                        class="la la-close"></i></a>
                                            <span class="status">
                        <span class="kt-switch kt-switch--outline kt-switch--icon kt-switch--brand ">
                        <label class="mb-0">تفعيل/إلغاء القطعة
                        <input type="checkbox" {{$piece->is_active?'checked':''}} id="status" data-url="{{route('panel.pieces.active.active',$piece->id)}}" name="" class="operations">
                        <span>

                        </span>
                        </label>
                        </span>
                        </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--end::Portlet-->

                        </div>
                    @endforeach
                </div>

                <!--end: Datatable -->
            </div>
            {!! Form::close() !!}

        </div>

    </div>

    <!-- end:: Content -->


    @push('panel_js')
        <script src="{{asset('panel/js/post.js')}}"></script>

        <!--begin::Page Vendors(used by this page) -->
        <script src="{{asset('panel/js/jquery-ui.bundle.js')}}" type="text/javascript"></script>

        <!--end::Page Vendors -->

        <!--begin::Page Scripts(used by this page) -->
        <script src="{{asset('panel/js/draggable.js')}}" type="text/javascript"></script>

        <!--end::Page Scripts -->
        <script>
            $(document).on('click', '.operations', function () {
                var route = $(this).data('url');

                $.ajax({
                    type: 'POST',
                    url: route,
                    data: "",
                    // contentType: false,
                    // processData: false,
                    success: function (data) {
                        console.log('done');

                    }
                }).fail(function (jqXhr) {
                }).always(function () {
                });
            });
        </script>


    @endpush

@stop
