@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <style>
        .badge {

            padding: 1.25em 0.8em;
            cursor: pointer;
        }

        .hh-grayBox {
            background-color: #F8F8F8;
            margin-bottom: 20px;
            padding: 35px;
            margin-top: 20px;
        }

        .pt45 {
            padding-top: 45px;
        }

        .order-tracking {
            text-align: center;
            width: 33.33%;
            position: relative;
            display: block;
            cursor: pointer;
        }

        .printOrder {
            cursor: pointer;
        }

        .order-tracking .is-complete {
            display: block;
            position: relative;
            border-radius: 50%;
            height: 30px;
            width: 30px;
            border: 0px solid #AFAFAF;
            background-color: #f7be16;
            margin: 0 auto;
            transition: background 0.25s linear;
            -webkit-transition: background 0.25s linear;
            z-index: 2;
        }

        .order-tracking .is-complete:after {
            display: block;
            position: absolute;
            content: '';
            height: 14px;
            width: 7px;
            top: -2px;
            bottom: 0;
            left: 5px;
            margin: auto 0;
            border: 0px solid #AFAFAF;
            border-width: 0px 2px 2px 0;
            transform: rotate(45deg);
            opacity: 0;
        }

        .order-tracking.completed .is-complete {
            border-color: #27aa80;
            border-width: 0px;
            background-color: #27aa80;
        }

        .order-tracking.completed .is-complete:after {
            border-color: #fff;
            border-width: 0px 3px 3px 0;
            width: 7px;
            left: 11px;
            opacity: 1;
        }

        .order-tracking p {
            color: #A4A4A4;
            font-size: 10px;
            margin-top: 8px;
            margin-bottom: 0;
            line-height: 20px;
        }

        .order-tracking p span {
            font-size: 14px;
        }

        .order-tracking.completed p {
            color: #000;
        }

        /*.order-tracking::before {*/
        /*    content: '';*/
        /*    display: block;*/
        /*    height: 3px;*/
        /*    width: calc(100% - 40px);*/
        /*    background-color: #f7be16;*/
        /*    top: 13px;*/
        /*    position: absolute;*/
        /*    left: calc(-50% + 20px);*/
        /*    z-index: 0;*/
        /*}*/
        .order-tracking:first-child:before {
            display: none;
        }

        .order-tracking.completed:before {
            background-color: #27aa80;
        }

    </style>
@endsection

@section('content')
    <?php
    $column1 = 0;
    $column2 = 0;
    $column3 = 0;
    ?>
    @if (!Auth::user()->can('orders_daily_stuatus'))

        <?php
        $column1 = $column1 - 1;
        ?>
    @endif

    @if (!Auth::user()->can('orders_daily_print'))
        <?php
        $column2 = $column2 - 1;
        ?>
    @endif


    @if (!Auth::user()->can('orders_daily_edit'))
        <?php
        $column3 = $column3 - 1;
        ?>
    @endif
    <input id="column1" type="hidden" value="{{$column1}}">
    <section class="main-content">
        <div class="top-bar">

            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1 class=""> {{trans('panel.OrderDailyNumber')}} : <span class="counAllOrder">{{$counAllOrder}} </span></h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>


            <div class="row">
                <div class="col-md-5" style=" margin: auto;">
                    <div class="panel-me">
                        <div class="row">
                            <div class="col">

                                <div class="lable-me clr-t">
                                    <h6>{{trans('panel.OrderPreparedNumber')}}  : <span
                                            class="counAllPrepared">{{$counAllPrepared}}</span></h6>
                                </div>

                                <div class="lable-me me-clr">
                                    <h6> {{trans('panel.OrderInProccessNumber')}}  : <span
                                            class="counAllInProccess">{{$counAllInProccess}}</span></h6>

                                </div>
                            </div>

                        </div>
                    </div>


                </div>
                <div class="col-md-5     " style=" margin: auto;">
                    <div class="panel-me">
                        <div class="row">
                            <div class="col">

                                <div class="lable-me clr-t">
                                    <h6>{{trans('panel.OrderDeliverdNumber')}}  : <span
                                            class="counAllDeliverd">{{$counAllDeliverd}}</span></h6>
                                </div>

                                <div class="lable-me me-clr">
                                    <h6>{{trans('panel.OrderRemindNumber')}}  : <span class="counAllRemind">{{$counAllRemind}}</span></h6>

                                </div>
                            </div>

                        </div>
                    </div>


                </div>
            </div>
            <div class="row">
                <div class="col-2">
                    <a href="{{route("orders.ordersTomorrow_new")}}" target="_blank" class="btn btn-primary">
                        {{trans('panel.OrdersTomorrow')}}
                        <button class="btn btn-sm  " >
                            <span id="countM" class="counTomorroOrder">
{{--                                {{$counTomorroOrder}}--}}
                            </span>
                        </button>

                    </a>
                </div>
                <div class="col-2">
                    @if (Auth::user()->can('archives_orders_show'))
                        <a class="btn btn-primary" href="{{ route('orders.view') }}">{{trans('panel.OrdersArchives')}}
                        </a>

                    @endif
                </div>


                <div class="col-2">
                    @if (Auth::user()->can('address_change_requests'))
                        <a class="btn btn-primary" href="{{ route('updateCustomerLocationIndex') }}">{{trans('panel.UpdateRequestsAddress')}}
                        </a>

                    @endif
                </div>
                <div class="col-2">
                    <a class="btn btn-primary" href="{{ route('orders.daily.view.map') }}">{{trans('panel.OrdersMapView')}}
                    </a>
                </div>

            </div>

            {{--            <button  class="btn btn-success printData" style="margin: 3px">طباعة فواتير اليوم تجريبي</button>--}}
        </div>


        <div class="page-tabs">
            <div class="tab-content" id="nav-tabContent">
                @if(\Session::has('success'))
                    <div class='alert alert-success'>
                        <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                        {{ Session::get('success')}}
                    </div>
                @endif

                <div class="error_msg">

                </div>
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="row">
                        <div class="col-3  " style="margin:auto">
                            <label for="lang">{{trans('panel.deliveryTimes')}} </label>
                            <div class="form-group">
                                <select name="workingTime" id="workingTime" class="form-control">
                                    <option value="0">{{trans('panel.all')}}</option>
                                    @foreach($workingTime as $time)
                                        <option
                                            value="{{$time->id}}">{{$time['time_from'] . ' - ' . $time['time_to']}}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                        <div class="col-3  " style="margin:auto">
                            <label for="lang">{{trans('panel.areas')}} </label>
                            <div class="form-group">
                                <select name="location" id="location" class="form-control">
                                    <option value="0">{{trans('panel.all')}}</option>
                                    @foreach($locations as $location)
                                        <option
                                            value="{{$location->id}}">{{$location['name_ar'] }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                        <div class="col-3  " style="margin:auto">
                            <label for="lang">{{trans('panel.Status')}} </label>
                            <div class="form-group">
                                <select name="state" id="state" class="form-control">
                                    <option value=" ">{{trans('panel.all')}}</option>
                                    <option value="0">{{trans('panel.NotReady')}}</option>
                                    <option value="1">{{trans('panel.BeingProcessed')}}</option>
                                    <option value="2">{{trans('panel.InProgress')}}</option>
                                    <option value="3">{{trans('panel.Delivered')}}</option>


                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable table1" cellspacing="10">
                            <thead>
                            <tr>
                                {{--                                <th scope="col"></th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.name')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.customerNumber')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.makers')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.deliverys')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.deliverdDate')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.area')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.cost')}}
                                    </div>
                                </th>
                                @if (Auth::user()->can('orders_daily_stuatus'))
                                    <th scope="col">
                                        <div class="table-header">
                                            {{trans('panel.Status')}}
                                        </div>
                                    </th>
                                @endif


                                @if (Auth::user()->can('orders_daily_print'))
                                    <th scope="col" class="text-center  ">
                                        <i class="fa fa-print"></i>
                                    </th>
                                @endif

                                <th scope="col" class="text-center  ">
                                    ملاحظات
                                </th>

                                @if (Auth::user()->can('orders_daily_edit'))
                                    <th scope="col" class="text-center text-warning">
                                        <i class="fa fa-eye fa-fw"></i>
                                    </th>
                                @endif

                                <th scope="col" class="text-center text-warning">
                                    <i class="fa fa-check fa-fw"></i>
                                </th>

                                @if (Auth::user()->can('orders_daily_delete'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif

                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="https://www.gstatic.com/firebasejs/4.6.2/firebase.js"></script>
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script>
        $(document).ready(function () {

            function diff_minutes(dt2, dt1) {

                var diff = (dt2.getTime() - dt1.getTime()) / 1000;
                diff /= 60;
                return Math.abs(Math.round(diff));

            }

            function millisToMinutesAndSeconds(millis) {
                var minutes = Math.floor(millis / 60000);
                var seconds = ((millis % 60000) / 1000).toFixed(0);
                return minutes + ":" + (seconds < 10 ? '0' : '') + seconds;
            }

            var table = $('.dataTable').DataTable({

                "language": {

                    "decimal": "",

                    "emptyTable": "{{trans('panel.noDataToShow')}}",
                    "info": "{{trans('panel.show')}} _START_ {{trans('panel.to')}} _END_ {{trans('panel.from')}} _TOTAL_ {{trans('panel.element')}}",
                    "infoEmpty": "{{trans('panel.show')}} 0 {{trans('panel.to')}} 0 {{trans('panel.from')}} 0 {{trans('panel.element')}}",
                    "infoFiltered": "(filtered from _MAX_ total entries)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "{{trans('panel.show')}} _MENU_ {{trans('panel.fromTheElements')}}",
                    "loadingRecords": "Loading...",
                    "processing": "Processing...",
                    "search": "{{trans('panel.search')}}:",
                    "zeroRecords": "{{trans('panel.noSimilarItems')}}",
                    "paginate": {
                        "first": "{{trans('panel.first')}}",
                        "last": "{{trans('panel.last')}}",
                        "next": "{{trans('panel.next')}}",
                        "previous": "{{trans('panel.previous')}}"
                    },
                    "aria": {
                        "sortAscending": ": activate to sort column ascending",
                        "sortDescending": ": activate to sort column descending"
                    }

                },
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                processing: true,
                serverSide: true,
                // async: false,
                ajax: {

                    url: '{{route("orders.getAllDataDaily")}}',
                    type: 'GET',
                    // data:   {
                    //     "workingTime" : $('#workingTime').val()
                    // },
                    "data": function (d) {
                        d.extra_search = $('#workingTime').val();
                        d.location = $('#location').val();
                        d.state = $('#state').val();
                    }
                    // complete: function (data) {
                    // //
                    //     $('.counAllOrder').text(data.counAllOrder);
                    //     $('.counAllPrepared').text(data.counAllPrepared);
                    //     $('.counAllInProccess').text(data.counAllInProccess);
                    //     $('.counAllDeliverd').text(data.counAllDeliverd);
                    //     $('.counAllRemind').text(data.counAllRemind);
                    // }

                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'mobile', name: 'mobile'},
                    {data: 'order_date', name: 'order_date'},
                    {data: 'order_date', name: 'order_date'},
                    {data: 'data', name: 'data'},
                    {data: 'location', name: 'location'},
                    {data: 'total_after', name: 'total_after'},
                        @if (Auth::user()->can('orders_daily_stuatus'))
                    {
                        data: 'delivery_status', name: 'delivery_status'
                    },
                        @endif


                        @if (Auth::user()->can('orders_daily_print'))
                    {
                        data: 'print', name: 'print'
                    },
                        @endif


                    {
                        data: 'note', name: 'note'
                    },

                        @if (Auth::user()->can('orders_daily_edit'))
                    {
                        data: 'id', name: 'id'
                    },
                        @endif



                    {
                        data: 'id', name: 'id'
                    },
                        @if (Auth::user()->can('orders_daily_delete'))
                    {
                        data: 'id', name: 'id'
                    },
                    @endif

                    // {data: 'id', name: 'id'},

                ],
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    console.log(table.rows[1]);

                    var A = new Date();
                    var now = Date.now();
                    var time_from;
                    // var B =  Date.now().setTime(JSON.parse(aData.data).time.time_from);
                    // console.log(diff_minutes(A, B));
                    var month = A.getMonth() + 1;
                    if (JSON.parse(aData.data).time) {
                        time_from = JSON.parse(aData.data).time.time_from;
                    } else {
                        time_from = '00:00';
                    }
                    var dateObj = Date.parse(month + '/' + A.getDate() + '/' + A.getFullYear() + ' ' + time_from);

                    var diff = dateObj - now;
                    var reminder = millisToMinutesAndSeconds(diff);
                    console.log(reminder);
                    // if(reminder > 15){
                    //
                    // }else if(reminder > 10 && reminder < 15) {
                    //     table.rows[1].css('background-color', 'Red');
                    // } else if(reminder > 5 && reminder < 10){
                    //     $('td', nRow).css('background-color', 'orange');
                    // }else if(reminder > 0 && reminder < 5){
                    //     $('td', nRow).css('background-color', 'yellow');
                    // }else{
                    //     $('td', nRow).css('background-color', 'Black');
                    // }


                    // $('td', nRow).css('background-color', 'Red');
                },
                "columnDefs": [
                    {
                        "render": function (data, type, row) {
                            return row.customer_data.first_name + ' ' + row.customer_data.last_name;
                        },
                        "targets": 0,
                        "className": "text-center",
                    }
                    ,
                    {

                        "render": function (data, type, row) {
                            return row.customer_data.mobile;

                        },
                        "targets": 1,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {

                            return '<div class="form-group   lable-fet"  >' +
                                '<select class="form-control" name="delivery" data-order_id="' +
                                row.id +
                                '">' +
                                '<option value = "0"> {{trans("panel.SelectTheConnector")}} </option>' +
                                @foreach ($deliveries as $val)
                                    '<option  value="{{$val->id}}" ' +
                                (row.delivery_id == '{{$val->id}}' ? 'selected' : '') +
                                '>' +
                                '{{$val->full_name}}' +
                                '' +
                                '</option>' +
                                @endforeach

                                    '</select>' +
                                '</div>' +
                                '';
                        },
                        "className": "text-center",
                        "targets": 3
                    },

                    {

                        "render": function (data, type, row) {

                            return '<div class="form-group   lable-fet"  >' +
                                '<select class="form-control" name="maker" data-order_id="' +
                                row.id +
                                '">' +
                                '<option value = "0">{{trans("panel.SelectTheConnector")}}  </option>' +
                                @foreach ($makers as $val)
                                    '<option  value="{{$val->id}}" ' +
                                (row.maker_id == '{{$val->id}}' ? 'selected' : '') +
                                '>' +
                                '{{$val->full_name}}' +
                                '' +
                                '</option>' +
                                @endforeach

                                    '</select>' +
                                '</div>' +
                                '';
                        },
                        "className": "text-center",
                        "targets": 2
                    },

                    {

                        "render": function (data, type, row) {
                            // return '1';
                            if (JSON.parse(data).time) {
                                return JSON.parse(data).time.time_from + ' - ' + JSON.parse(data).time.time_to;
                            } else {
                                return 'حدث خطا'
                            }


                        },
                        "targets": 4,
                        "className": "text-center",

                    },

                    {

                        "render": function (data, type, row) {
                            if (row.location_data.location) {
                                return row.location_data.location.name_ar
                            }


                        },
                        "className": "text-center",
                        "targets": 5
                    },
                    {

                        "render": function (data, type, row) {

                            return data;
                        },
                        "className": "text-center",
                        "targets": 6
                    },
                        @if (Auth::user()->can('orders_daily_stuatus'))
                    {

                        "render": function (data, type, row) {
                            var delivery_status = row.delivery_status;

                            var state1 = '';
                            var state2 = '';
                            var state3 = '';
                            if (delivery_status == 1 || delivery_status == 2 || delivery_status == 3) {
                                state1 = 'completed';
                            }
                            if (delivery_status == 2 || delivery_status == 3) {
                                state2 = 'completed';
                            }
                            if (delivery_status == 3) {
                                state3 = 'completed';
                            }


                            return '<div class="row"> ' +
                                '<div class="col-12 col-md-10      pb20">' +
                                '  <div class="row justify-content-between">' +
                                '<div class="order-tracking state1  ' +
                                state1 +
                                '">' +
                                '<span class="is-complete     " data-id="' +
                                row.id +
                                '" data-state="1"> </span>' +
                                '       <p> {{trans('panel.Preparing')}} </p>' +
                                '  </div>' +


                                '<div class="order-tracking state2 ' +
                                state2 +
                                '">' +
                                '<span class="is-complete     " data-id="' +
                                row.id +
                                '" data-state="2"> </span>' +
                                '       <p> {{trans('panel.Delivering')}} </p>' +
                                '  </div>' +

                                '<div class="order-tracking state3 ' +
                                state3 +
                                '">' +
                                '<span class="is-complete     " data-id="' +
                                row.id +
                                '" data-state="3"> </span>' +
                                '       <p>{{trans('panel.Delivered')}}</p>' +
                                '  </div>' +
                                '  </div>' +
                                '  </div>' +
                                '  </div>'

                        },
                        "className": "text-center",

                        "targets": 7
                    },
                        @endif
                        @if (Auth::user()->can('orders_daily_print'))
                    {

                        "render": function (data, type, row) {
                            return ' <i class="fa fa-print printOrder" data-id="' +
                                row.id +

                                '"></i>' +
                                '' +
                                '' +
                                '' +
                                ''


                        },
                        "className": "text-center",
                        @if (!Auth::user()->can('orders_daily_stuatus'))
                        "targets": 7,
                        @else
                        "targets": 8
                        @endif

                    },
                        @endif


                    {

                        "render": function (data, type, row) {
                            var className = 'fa fa-times';
                            var color = 'red';
                            if (data) {
                                className = 'fas fa-circle';
                                color = 'green';
                            }

                            return ' <i class=" ' +
                                className +
                                '"  style=" color:' +
                                color +
                                ' ;font-size: large"></i>';


                        },
                        "className": "text-center",
                        @if (Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print'))
                        "targets": 9,
                        @elseif(Auth::user()->can('orders_daily_stuatus') || Auth::user()->can('orders_daily_print'))
                        "targets": 8,
                        @else
                        "targets": 7
                        @endif
                    },

                        @if (Auth::user()->can('orders_daily_edit'))
                    {

                        "render": function (data, type, row) {
                            var baseurl = '{{  url('') }}';
                            var a = baseurl+'/orders/items' + '/' + row.id;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-eye fa-fw"></i></a>' +
                                '' +
                                ''


                        },
                        "className": "text-center",
                        @if (Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print'))
                        "targets": 10,
                        @elseif(Auth::user()->can('orders_daily_stuatus') || Auth::user()->can('orders_daily_print'))
                        "targets": 9,
                        @else
                        "targets": 8
                        @endif
                    },
                        @endif

                    {

                        "render": function (data, type, row) {
                            var a = '{{url('/orders/itemsSale')}}' + '/' + row.id;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-check fa-fw"></i></a>' +
                                '' +
                                ''


                        },
                        "className": "text-center",
                        @if (Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print')&& Auth::user()->can('orders_daily_edit'))
                        "targets": 11,
                        @elseif(Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print'))
                        "targets": 10,
                        @elseif(Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_edit'))
                        "targets": 10,
                        @elseif(Auth::user()->can('orders_daily_print') && Auth::user()->can('orders_daily_edit'))
                        "targets": 10,
                        @elseif(!Auth::user()->can('orders_daily_stuatus')&& !Auth::user()->can('orders_daily_print') && !Auth::user()->can('orders_daily_edit'))
                        "targets": 8,
                        @else
                        "targets": 9
                        @endif
                    },

                        @if (Auth::user()->can('orders_daily_delete'))
                    {

                        "render": function (data, type, row) {
                            var message = ' {{trans("file.Delete")}}';
                            return ' <a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                message +
                                ' " data-id="' +
                                row.id +
                                '"><i class="fa fa-trash fa-fw"></i></a>' +
                                '' +
                                '' +
                                '' +
                                ''


                        },
                        "className": "text-center",
                        @if (Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print')&& Auth::user()->can('orders_daily_edit'))
                        "targets": 12,
                        @elseif(Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_print'))
                        "targets": 11,
                        @elseif(Auth::user()->can('orders_daily_stuatus') && Auth::user()->can('orders_daily_edit'))
                        "targets": 11,
                        @elseif(Auth::user()->can('orders_daily_print') && Auth::user()->can('orders_daily_edit'))
                        "targets": 11,
                        @elseif(!Auth::user()->can('orders_daily_stuatus')&& !Auth::user()->can('orders_daily_print') && !Auth::user()->can('orders_daily_edit'))
                        "targets": 9,
                        @else
                        "targets": 10
                        @endif
                    },
                    @endif


                ],
                "order": [[0, "asc"]],
                "fnDrawCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {

                    $('.counAllOrder').text(nRow.json.counAllOrder);
                    $('.counAllPrepared').text(nRow.json.counAllPrepared);
                    $('.counAllInProccess').text(nRow.json.counAllInProccess);
                    $('.counAllDeliverd').text(nRow.json.counAllDeliverd);
                    $('.counAllRemind').text(nRow.json.counAllRemind);
                    $('.counTomorroOrder').text(nRow.json.counTomorroOrder);

                }
            });
            $('#workingTime').on('change', function () {
                table.ajax.reload(null, false);
            });

            $('#location').on('change', function () {
                table.ajax.reload(null, false);
            });

            $('#state').on('change', function () {
                table.ajax.reload(null, false);
            });
            setInterval(function () {
                table.ajax.reload(null, false);
            }, 10000)

            // var firebaseConfig = {
            //     apiKey: "AIzaSyB8YagL2BMQ-vpb52kDNtcdSQSM7zFX4YQ",
            //     authDomain: "pazar-4dc91.firebaseapp.com",
            //     databaseURL: "https://pazar-4dc91.firebaseio.com",
            //     projectId: "pazar-4dc91",
            //     storageBucket: "pazar-4dc91.appspot.com",
            //     messagingSenderId: "48910429870",
            //     appId: "1:48910429870:web:4785032d43b4287bab073f"
            // };
            // firebase.initializeApp(firebaseConfig);
            //
            // const dbRef = firebase.database().ref().child('orders');
            // console.log(dbRef);
            // dbRef.on('child_added', function (data) {
            //     table.ajax.reload(null, false);
            // });
        });

    </script>
    <script>

        $(document).ready(function () {

            $('.table1 ').on('change', 'select[name=delivery]', function () {
                var order_id = $(this).data('order_id');
                var t = $(this);
                var delivery_id = $(this).val();

                $.ajax({
                    url: '{{ route('orders.liveUpdate') }}',
                    type: 'post',
                    data: {
                        'order_id': order_id,
                        'field': 'delivery_id',
                        'value': delivery_id,
                    },
                    success: function (data) {
                        if (data == -1) {
                            alert( '{{trans('file.ServerError')}}');
                            return false;
                        }

                    }
                });
            });

            $('.table1 ').on('change', 'select[name=maker]', function () {
                var order_id = $(this).data('order_id');
                var t = $(this);
                var delivery_id = $(this).val();

                $.ajax({
                    url: '{{ route('orders.liveUpdate') }}',
                    type: 'post',
                    data: {
                        'order_id': order_id,
                        'field': 'maker_id',
                        'value': delivery_id,
                    },
                    success: function (data) {
                        if (data == -1) {
                            alert( '{{trans('file.ServerError')}}');
                            return false;
                        }

                    }
                });
            });


            var t;
            $(".dataTable").on("click", ".delete-confirm", function (e) {
                e.preventDefault();
                t = $(this);
                var message = $(this).data('message');
                $('#delModal .modal-header h3').html(message);
                $('#delModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
                $('#delModal').modal('show');
            });

            $('#btnYes1').click(function () {
                var id = $(t).data('id');
                $.ajax({
                    type: 'post',
                    url: '{{route('orders.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                    }
                });
            });

            function printExternal(id) {
                var baseurl = '{{ env('SYSTEM_URL') }}';
                var printWindow = window.open(baseurl + 'printBillings', 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
                printWindow.addEventListener('load', function () {
                    printWindow.print();
                    printWindow.close();
                }, true);
// console.log('https://stat.testarapeak.com/printBilling/'+id +'/'+rewared);
            }

            function printExternalSingle(id) {
                // var baseurl = window.location.origin;
                var baseurl = '{{ env('SYSTEM_URL') }}';
                var printWindow = window.open(baseurl + 'printBilling/' + id+"?contry_id={{ auth()->user()->current_country }}", 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
                printWindow.addEventListener('load', function () {
                    printWindow.print();
                    // printWindow.close();
                }, true);
                // console.log('https://stat.testarapeak.com/printBilling/'+id +'/'+rewared);
            }

            $('.printData').click(function () {
                var id = $(this).data('id');
                printExternal(id);
            });
            // $('.printOrder').click(function () {
            $(".dataTable").on("click", ".printOrder", function (e) {
                var id = $(this).data('id');
                printExternalSingle(id);
            });
            var th;
            // $('.is-complete').click(function () {
            $(".dataTable").on("click", ".is-complete", function (e) {
                th = $(this);
                var id = $(this).data('id');
                // alert(id);
                var state = $(this).data('state');

                $.ajax({
                    type: 'post',
                    url: '{{route('orders.updateDeliveryStatus')}}',
                    data: {
                        'id': id,
                        'state': state,
                    },
                    success: function (data) {
                        $('.counAllPrepared').text(data.counAllPrepared);
                        $('.counAllInProccess').text(data.counAllInProccess);
                        $('.counAllDeliverd').text(data.counAllDeliverd);
                        $('.counAllRemind').text(data.counAllRemind);

                        if (data.state == 1) {
                            th.parent().parent().find('.state1').addClass('completed');
                            th.parent().parent().find('.state2').removeClass('completed');
                            th.parent().parent().find('.state3').removeClass('completed');

                            // printExternalSingle(id);
                        } else if (data.state == 2) {
                            th.parent().parent().find('.state1').addClass('completed');
                            th.parent().parent().find('.state2').addClass('completed');
                            th.parent().parent().find('.state3').removeClass('completed');

                        } else if (data.state == 3) {
                            th.parent().parent().find('.state1').addClass('completed');
                            th.parent().parent().find('.state2').addClass('completed');
                            th.parent().parent().find('.state3').addClass('completed');
                        } else {
                            th.parent().parent().find('.state1').removeClass('completed');
                            th.parent().parent().find('.state2').removeClass('completed');
                            th.parent().parent().find('.state3').removeClass('completed');
                        }
                    }
                });
            });

        });

    </script>
    {{--    var firebaseConfig = {--}}
    {{--    apiKey: "AIzaSyB8YagL2BMQ-vpb52kDNtcdSQSM7zFX4YQ",--}}
    {{--    authDomain: "pazar-4dc91.firebaseapp.com",--}}
    {{--    databaseURL: "https://pazar-4dc91.firebaseio.com",--}}
    {{--    projectId: "pazar-4dc91",--}}
    {{--    storageBucket: "pazar-4dc91.appspot.com",--}}
    {{--    messagingSenderId: "48910429870",--}}
    {{--    appId: "1:48910429870:web:4785032d43b4287bab073f"--}}
    {{--    };--}}
    {{--    // Initialize Firebase--}}
    {{--    firebase.initializeApp(firebaseConfig);--}}


    <script>
        $(document).ready(function () {


        });


    </script>
    {{--    <script>--}}
    {{--        var--}}
    {{--            cashier = 0,--}}
    {{--            RepeatTime = 4,--}}
    {{--            auth = true,--}}
    {{--            timeout = 10000;--}}
    {{--        if (auth) {--}}
    {{--            var notify = setInterval(function () {--}}
    {{--                if (cashier == RepeatTime) {--}}
    {{--                    var--}}
    {{--                        url = "{{route('orders.ordersDailyNarby')}}";--}}
    {{--                    $.ajax({--}}
    {{--                        url: url,--}}
    {{--                        type: 'GET',--}}
    {{--                        data: "",--}}
    {{--                    }).fail(function (data) {--}}
    {{--// var response = data.responseJSON;--}}
    {{--// var message   = response.message;--}}
    {{--// var file      = response.file;--}}
    {{--// var exception = response.exception;--}}
    {{--// var line      = response.line;--}}
    {{--// console.log("Message: "+message+" \nFile: "+ file + " \nLine: "+ line + " \nException: "+ exception);--}}
    {{--                    }).done(function (e) {--}}
    {{--                        $(".order").each(function (index) {--}}
    {{--                            var id = $(this).data('id');--}}
    {{--                            if (e.array15M.includes(id)) {--}}
    {{--                                $(this).css("background-color", "#feff9e");--}}
    {{--                            }--}}

    {{--                            if (e.array30M.includes(id)) {--}}
    {{--                                $(this).css("background-color", "#ffe4e4");--}}
    {{--                            }--}}


    {{--                        });--}}
    {{--// if (e.newMessage>0){--}}
    {{--//     $("#messagesCount").html('<span class="m-badge m-badge--danger">'+e.newMessage+'</span>');--}}
    {{--// }else{--}}
    {{--//     $("#messagesCount").html('');--}}
    {{--// }--}}
    {{--// if (e.newTeacher>0){--}}
    {{--//     $("#teacherCount").html('<span class="m-badge m-badge--danger">'+e.newTeacher+'</span>');--}}
    {{--// }else{--}}
    {{--//     $("#teacherCount").html('');--}}
    {{--// }--}}
    {{--                        console.log(e.array15M);--}}
    {{--// $('#sound').html(e.audio);--}}
    {{--                    });--}}
    {{--                    cashier = 0;--}}
    {{--                }--}}
    {{--                cashier++;--}}
    {{--            }, timeout);--}}
    {{--        }--}}
    {{--    </script>--}}
    <div id="sound"></div>
@endsection
{{--

@extends('layouts.admin')

@section('content')
<div class="page-header">
<h1 class="page-title">عرض الطلبيات</h1>
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="{{url('/')}}">الرئيسية</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0)">الطلبيات</a></li>
<li class="breadcrumb-item active">عرض الطلبيات</li>
</ol>
<div class="page-header-actions">
--}}{{--<a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
data-original-title="اضافة جديد" href="{{route('orders.add')}}">
<i class="icon md-notifications-add" aria-hidden="true"></i>
</a>
<button type="button" data-type="1" class="activate_all_btn btn btn-sm btn-icon btn-success btn-round" data-toggle="tooltip"
data-original-title="تفعيل المحدد">
<i class="icon md-notifications-active" aria-hidden="true"></i>
</button>
<button type="button" data-type="0"  class="deactivate_all_btn btn btn-sm btn-icon btn-warning btn-round" data-toggle="tooltip"
data-original-title="إلغاء تفعيل المحدد">
<i class="icon md-notifications-off" aria-hidden="true"></i>
</button>--}}{{--
--}}{{--<button type="button" class="delete_all_btn btn btn-sm btn-icon btn-danger btn-round" data-toggle="tooltip"
data-original-title="حذف المحدد">
<i class="icon md-delete" aria-hidden="true"></i>
</button>--}}{{--
</div>
</div>






<div class="page-content">
@if(\Session::has('success'))
<div class='alert alert-success'>
<button data-dismiss='alert' class='close m' type='button'>&times;</button>
{{ Session::get('success')}}
</div>
@endif
<div class="error_msg">

</div>
<!-- Panel Table Tools -->
<div class="panel">
<header class="panel-heading">
<h3 class="panel-title">عرض الطلبيات</h3>
</header>

<div class="panel-body">
<table class="table table-hover dataTable table-striped table-bordered w-full" id="exampleTableTools">
<thead>
<tr>
<th>
<div class="checkbox-custom checkbox-primary">
<input type="checkbox" id="inputUnchecked" class="group-checkable" />
<label for="inputUnchecked"></label>
</div>
</th>
<th>رقم الزبون</th>
<th>وقت التوصيل</th>
<th>العنوان</th>
<th class="text-center">التحكم</th>
</tr>
</thead>
<tbody>
@if(empty($data))
<tr class="text-center"><td colspan="6">لا يوجد بيانات لعرضها</td></tr>
@else
@foreach ($data as $val)
<tr>
<td>
<div class="checkbox-custom checkbox-primary">
<input type="checkbox" name="orders_box[]" id="orders_box" class="checkboxes" value="{{ $val->id }}" />
<label for="orders_box"></label>
</div>
</td>
<td>{{ $val->customer_data['mobile'] }}</td>
<td>{{ json_decode($val->data)->time->time_from .' - '.json_decode($val->data)->time->time_to}}</td>
<td>{{json_decode($val->data)->location->name}}</td>

<td class="text-center">
<a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
data-original-title="{{trans('file.view')}}" href="{{route('orders.show.items',$val->id)}}">
<i class="icon md-edit" aria-hidden="true"></i>
</a>
--}}{{--<button type="button"  class="btn btn-sm btn-icon @if($val->active == 1)  {{'btn-warning'}} @else {{'btn-success'}} @endif  btn-round active-confirm" data-message="{{$val->active}}" data-id="{{$val->id}}" data-toggle="tooltip"
data-original-title="@if($val->active == 1)  {{ trans('file.Deactivation') }} @else {{ trans('file.Activation') }} @endif">
<i class="icon md-notifications" aria-hidden="true"></i>
</button>

<button type="button" class="btn btn-sm btn-icon btn-danger btn-round delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$val->id}}" data-toggle="tooltip"
data-original-title="{{trans('file.Delete')}}">
<i class="icon md-delete" aria-hidden="true"></i>
</button>--}}{{--
</td>
</tr>
@endforeach
@endif
</tbody>
</table>
</div>
</div>
<!-- End Panel Table Tools -->

</div>

@endsection


@section('js')
--}}{{--<script>
var t;

$(".dataTable").on("click", ".active-confirm", function(e){
e.preventDefault();
t = $(this);
var message;
if( $(this).data('message') == 1) message = '{{trans('file.Deactivation')}}'; else message='{{trans('file.Activation')}}';
$('#myModal .modal-header h3').html(message);
$('#myModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+message+"</span> "+'{{trans('file.Confirm_Message1')}}'+" ");
$('#myModal').modal('show');

});
$('#active_btn').click(function(){

var id= $(t).data('id');
var status = $(t).data('message');

$.ajax({
type: 'post',
url: '{{route('orders.activation')}}',
data: {
'id': id,
'active': status
},
success: function (data) {
$(t).data('message',data);
if(data == 0) {
$(t).removeClass('btn-warning');
$(t).addClass('btn-success');
$(t).attr('data-original-title','{{trans('file.Activation')}}');
$(t).parent().parent().find('#status_msg').html('<span class="badge badge-danger">'+'{{trans('file.Deactivate')}}'+'</span>');
$('#myModal').modal('hide');
}else if(data == 1){
$(t).removeClass('btn-success');
$(t).addClass('btn-warning');
$(t).attr('data-original-title','{{trans('file.Deactivation')}}');
$(t).parent().parent().find('#status_msg').html('<span class="badge badge-success">'+'{{trans('file.Activate')}}'+'</span>');
$('#myModal').modal('hide');
}
}
});
});


$(".dataTable").on("click", ".delete-confirm",function(e){
e.preventDefault();
t=$(this);
var message =$(this).data('message');
$('#delModal .modal-header h3').html(message);
$('#delModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+message+"</span> "+'{{trans('file.Confirm_Message1')}}'+" ");
$('#delModal').modal('show');
});

$('#btnYes1').click(function(){
var id= $(t).data('id');
$.ajax({
type: 'post',
url: '{{route('orders.delete')}}',
data: {
'id': id,
},
success: function (data) {
$(t).parent().parent().fadeOut('1000');
$('#delModal').modal('hide');
}
});
});



$('.activate_all_btn').on("click",function(e){
t = $(this);
var id = [];
$('input[name="orders_box[]"]:checked').each(function(){
id.push($(this).val());
});
if(id.length <= 0){
var err_msg = "{{trans('file.noSelected_msg')}}";
var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
$('.error_msg').html(msg);
}else{
$('#ActivationAllModal .modal-header h3').html(""+'{{trans('file.Activation')}}'+"");
$('#ActivationAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Activation')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
$('#ActivationAllModal').modal('show');
}
});

$('.deactivate_all_btn').on("click",function(e){
t = $(this);
var id = [];
$('input[name="orders_box[]"]:checked').each(function(){
id.push($(this).val());
});
if(id.length <= 0){
var err_msg = "{{trans('file.noSelected_msg')}}";
var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
$('.error_msg').html(msg);
}else{
$('#ActivationAllModal .modal-header h3').html(""+'{{trans('file.Activation')}}'+"");
$('#ActivationAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Activation')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
$('#ActivationAllModal').modal('show');
}
});

$('#btnActivationAll').click(function(){
var id = [];
$('input[name="orders_box[]"]:checked').each(function(){
id.push($(this).val());
});
$.ajax({
type: 'post',
url: '{{route('orders.activation.all')}}',
data: {
'ids': id,
'type' : t.data('type')
},
success: function (data) {
$('#ActivationAllModal').modal('hide');
location.reload();
}
});
});



$('.delete_all_btn').on("click",function(e){
t = $(this);
var id = [];
$('input[name="orders_box[]"]:checked').each(function(){
id.push($(this).val());
});
if(id.length <= 0){
var err_msg = "{{trans('file.noSelected_msg')}}";
var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
$('.error_msg').html(msg);
}else{
$('#delAllModal .modal-header h3').html(""+'{{trans('file.Delete')}}'+"");
$('#delAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Delete')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
$('#delAllModal').modal('show');
}
});

$('#btnDeleteAll').click(function(){
var id = [];
$('input[name="orders_box[]"]:checked').each(function(){
id.push($(this).val());
});
$.ajax({
type: 'post',
url: '{{route('orders.delete.all')}}',
data: {
'ids': id,
},
success: function (data) {
$('#delAllModal').modal('hide');
location.reload();
}
});
});







</script>--}}{{--
@endsection--}}
