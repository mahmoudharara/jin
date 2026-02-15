@extends('panel.layouts.index',['sub_title' => trans('panel.customerManagement') ,'is_active'=>'customer'])
@push('panel_css')
@endpush
@section('main')

    <!-- begin:: Content -->
    
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.customerManagement')
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body pb-0">
                <div class="kt-form kt-form--label-right    ">
                    <div class="row align-items-center">

                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-8 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <input type="text" class="form-control"
                                               placeholder="@lang('panel.SearchTitle')"
                                               id="generalSearch">
                                        <span class="kt-input-icon__icon kt-input-icon__icon--left">
                                  <span><i class="la la-search"></i></span>
                                </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                       

                </div>
            </div>
            <div class="kt-portlet__body kt-portlet__body--fit px-4">

                <!--begin: Datatable -->
                <div class="kt-datatable" id="ajax_data"></div>

                <!--end: Datatable -->
            </div>

        </div>

    </div>

    <!-- end:: Content -->



@stop
@push('panel_js')

    <script>
        $('.bootstrap-select').selectpicker();
        // $('#deliver_types').on('change', function () {
        //     tbl.search($(this).val(), 'deliver_types');
        // });
        $('#location').on('change', function () {

            var id = $(this).val()
            var path = '{{url('admin/locations/find')}}' + '/' + id;
            $.ajax({
                type: 'get',
                url: path,
                success: function (data) {
                    if (data.status && data.item ) {
                        console.log(data.item)
                        $('#time').html(data.item).selectpicker('refresh');
                        $('.time-row').fadeOut(300).fadeIn(300).fadeOut(300).fadeIn(300);

                    }

                }
            });
            tbl.search($(this).val(), 'location_id');
        });
        $('#time').on('change', function () {
            tbl.search($(this).val(), 'time_id');
        });
        $('#delivery_status').on('change', function () {
            tbl.search($(this).val(), 'delivery_status');
        });

    </script>
    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.custmoer.all.data') }}';
        window.columns = [

            {
                field: 'id',
                title: '{{trans("panel.customerNumber")}}',
                width: 50,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return `<span class="kt-badge kt-badge--brand kt-badge--xl">` + data.id + `</span>`;

                },
            },

            {
                field: 'first_name',
                title: '{{trans("panel.customerName" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.first_name +''
                }
            },
            {
                field: '',
                title: '{{trans("panel.customerNumber" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.mobile;
                }
            },
           


        ];

        

    </script>



@endpush
