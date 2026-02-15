@extends('panel.layouts.index',['sub_title' => trans('panel.OrderManagement') ,'is_active'=>'orders'])
@push('panel_css')
@endpush
@section('main')

    <!-- begin:: Content -->
    <div class="kt-portlet" style="margin-left: 70px ; margin-right: 70px">
        <div class="kt-portlet__body kt-portlet__body--fit">
            <div class="row row-no-padding row-col-separator-xl">

                <div class="col-md-10 col-lg-10 col-xl-4">

                    <!--begin:: Widgets/Stats2-1 -->
                    <div class="kt-widget1">
                        <div class="kt-widget1__item">
                            <div class="kt-widget1__info">
                                <h3 class="kt-widget1__title">Member Profit</h3>
                                <span class="kt-widget1__desc">Awerage Weekly Profit</span>
                            </div>
                            <span class="kt-widget1__number kt-font-brand">+$17,800</span>
                        </div>


                    </div>

                    <!--end:: Widgets/Stats2-1 -->
                </div>
                <div class="col-md-10 col-lg-10 col-xl-4">

                    <!--begin:: Widgets/Stats2-2 -->
                    <div class="kt-widget1">
                        <div class="kt-widget1__item">
                            <div class="kt-widget1__info">
                                <h3 class="kt-widget1__title">IPO Margin</h3>
                                <span class="kt-widget1__desc">Awerage IPO Margin</span>
                            </div>
                            <span class="kt-widget1__number kt-font-success">+24%</span>
                        </div>

                    </div>

                    <!--end:: Widgets/Stats2-2 -->
                </div>
                <div class="col-md-10 col-lg-10 col-xl-4">

                    <!--begin:: Widgets/Stats2-3 -->
                    <div class="kt-widget1">
                        <div class="kt-widget1__item">
                            <div class="kt-widget1__info">
                                <h3 class="kt-widget1__title">Orders</h3>
                                <span class="kt-widget1__desc">Awerage Weekly Orders</span>
                            </div>
                            <span class="kt-widget1__number kt-font-success">+15%</span>
                        </div>


                    </div>

                    <!--end:: Widgets/Stats2-3 -->
                </div>


            </div>
        </div>
    </div>
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.OrderManagement')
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
                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon">
                                        <div class="kt-form__control">
                                            <lable class="entry-box-content-title">@lang('panel.areas')</lable>
                                            <select class="form-control bootstrap-select" id="location"
                                                    title=@lang('panel.Select') >
                                                <option value=" ">الكل</option>
                                                @foreach($currant_locations as $currant_location )
                                                    <option
                                                        value="{{$currant_location->id}}">{{$currant_location->name_ar}}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon">
                                        <div class="kt-form__control time-row" >
                                            <lable class="entry-box-content-title">@lang('panel.deliveryTimes')</lable>
                                            <select class="form-control bootstrap-select" id="time"
                                                    title=@lang('panel.Select') >
                                                <option value=" ">الكل</option>


                                            </select>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon">
                                        <div class="kt-form__control">
                                            <lable class="entry-box-content-title">@lang('panel.Status')</lable>
                                            <select class="form-control bootstrap-select"
                                                    title=@lang('panel.Select') id="delivery_status">
{{--                                                <option value=" ">الكل</option>--}}
                                                <option value=" ">@lang('panel.all')</option>
                                                <option value="0">@lang('panel.NotReady') </option>
                                                <option value="1">@lang('panel.BeingProcessed') </option>
                                                <option value="2">@lang('panel.InProgress') </option>
                                                <option value="3">@lang('panel.Delivered') </option>

                                            </select>
                                        </div>
                                    </div>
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
        window.data_url = '{{route('panel.orders.all.data')}}';
        window.columns = [

            {
                field: 'id',
                title: '{{trans("panel.OrdersNumber")}}',
                width: 50,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return `<span class="kt-badge kt-badge--brand kt-badge--xl">` + data.id + `</span>`;

                },
            },

            {
                field: 'customer_name',
                title: '{{trans("panel.customerName" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.customer_data.first_name + ' ' + data.customer_data.last_name;
                }
            },
            {
                field: 'customer_mobile',
                title: '{{trans("panel.mobile" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.customer_data.mobile;
                }
            },
            {
                field: 'location',
                title: '{{trans("panel.area" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if (data.location_data.location) {
                        return data.location_data.location.name_ar;
                    }
                }
            },
            {
                field: 'time',
                title: '{{trans("panel.deliverTime" )}}',
                // sortable: 'asc',
                width: 120,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if (JSON.parse(data.data).time) {
                        return `<span class="kt-badge kt-badge--brand kt-badge--inline">` + JSON.parse(data.data).time.time_from +
                            `</span>` + `<span class="kt-badge kt-badge--warning kt-badge--inline">` + JSON.parse(data.data).time.time_to + ` </span>`;
                    } else {
                        return '-'
                    }

                }
            },
            {
                field: 'cost',
                title: '{{trans("panel.cost" )}}',
                // sortable: 'asc',
                width: 50,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return `<span class="kt-label-bg-color-2" style="padding: 5px;  color: #fff;">` + data.total_after + `</span>`


                }
            }, {
                field: 'note',
                title: '{{trans("panel.CustomerNote" )}}',
                // sortable: 'asc',
                width: 50,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if (data.note) {
                        return ` <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"  title="` + data.note + `
">
                             <i class="flaticon-menu-1

"></i>
                    </a> `;

                    } else {

                        return `
                   <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"   title="{{trans("panel.notFount" )}}">
                        <i class="flaticon-close

"style="color: red;"></i>
                    </a>
                  `;

                    }


                }
            },
            {
                field: 'delivery_status',
                title: '{{trans("panel.Status" )}}',
                sortable: false,
                width: 120,
                autoHide: false,
                template: function (data) {

                    return  '<select class="form-control form-control-sm form-filter kt-input" title="Select" data-col-index="1">' +
                        '<option value="0" ' +
                        (data.delivery_status == 0 ? 'selected' : '')+
                        '>{{trans("panel.Select" )}}</option>' +
                        '<option value="1"' +
                        (data.delivery_status == 1 ? 'selected' : '')+
                        '> {{trans( "panel.Preparing")}} </option>' +
                        '<option value="2"' +
                        (data.delivery_status == 2 ? 'selected' : '')+
                        '> {{trans( "panel.Delivering" )}} </option>' +
                        '<option value="3"' +
                        (data.delivery_status == 3 ? 'selected' : '')+
                        '> {{trans( "panel.Delivered" )}} </option>' +
                        '</select>'

                },
            },
            {
                field: 'delivery',
                title: '{{trans("panel.SelectTheConnector" )}}',
                sortable: false,
                width: 120,
                autoHide: false,
                template: function (data) {
                    return `<select class="form-control form-control-sm form-filter kt-input" title="Select" data-col-index="2">
 <option value="0"><span class="kt-badge kt-badge--inline kt-badge--success">{{trans('panel.Select')}}</span></option>


										 </select>`
                },
            },
            {
                field: 'maker',
                title: '{{trans("panel.SelectMaker" )}}',
                sortable: false,
                width: 120,
                autoHide: false,
                template: function (data) {
                    return `<select class="form-control form-control-sm form-filter kt-input" title="Select" data-col-index="2">
 <option value="0"><span class="kt-badge kt-badge--inline kt-badge--success">{{trans('panel.Select')}}</span></option>
										 </select>`
                },
            },
            {
                field: 'Actions',
                title: '{{trans("panel.actions" )}}',
                sortable: false,
                width: 110,
                overflow: 'visible',
                textAlign: 'left',
                autoHide: false,
                template: function () {
                    return `

                    <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="Edit details">
                        <i class="flaticon2-file"></i>
                    </a>
                    <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="Delete">
                        <i class="flaticon2-delete"></i>
                    </a> `

                        ;
                },
            }


        ];

        window.rows = {
            afterTemplate: function (row, data, index) {
                if (data.read_at) {
                    $(row).addClass('readed');
                }
            }

        }



        $('#location').on('change', function () {
            var id = $(this).val()
            var path = '{{url('admin/orders/edit')}}' + '/' + id;
            $.ajax({
                type: 'put',
                url: path,
                data: {
                    'field': 'delivery_id',
                    'value': delivery_id,
                },
                success: function (data) {
                    if (data.status && data.item ) {
                        console.log(data.item)
                        $('#time').html(data.item).selectpicker('refresh');
                        $('.time-row').fadeOut(300).fadeIn(300).fadeOut(300).fadeIn(300);

                    }

                }
            });
            });

    </script>



@endpush
