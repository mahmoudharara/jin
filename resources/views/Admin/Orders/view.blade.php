@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">

            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1> {{trans('panel.ordersShow')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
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
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable" cellspacing="10">
                            <thead>
                            <tr>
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
                                        {{trans('panel.orderDate')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.deliverdDate')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.address')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.cost')}}
                                    </div>
                                </th>


                                @if (Auth::user()->can('archives_orders_edit'))
                                    <th scope="col" class="text-center text-warning">
                                        <i class="fa fa-eye fa-fw"></i>
                                    </th>
                                @endif


                                @if (Auth::user()->can('archives_orders_delete'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif



                            </tr>
                            </thead>
                            <tbody>
{{--                            @if(empty($data))--}}
{{--                                <tr class="text-center"><td colspan="6">   {{trans('panel.noDataToShow')}}</td></tr>--}}
{{--                            @else--}}
{{--                                @foreach($data as $item)--}}
{{--                                    <tr id="{{ $item->id }}">--}}
{{--                                        <th scope="row">--}}
{{--                                            <input type="checkbox" name="customer_box[]" id="units_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>--}}
{{--                                        <td class="text-center">--}}
{{--                                            {{ $item->customer_data['first_name'].' '.$item->customer_data['last_name'] }}--}}
{{--                                        </td>--}}

{{--                                        <td class="text-center">--}}
{{--                                            {{ $item->customer_data['mobile'] }}--}}
{{--                                        </td>--}}

{{--                                        <td class="text-center">--}}
{{--                                            {{ $item->order_date }}--}}
{{--                                        </td>--}}

{{--                                        <td class="text-center">--}}
{{--                                            @if(isset(json_decode($item->data)->time->time_from))--}}
{{--                                                {{ date('H:i',strtotime(json_decode($item->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($item->data)->time->time_to))}}--}}
{{--                                            @endif--}}


{{--                                        </td>--}}

{{--                                        <td class="text-center">--}}
{{--                                            {{json_decode($item->data)->location->name}}--}}
{{--                                        </td>--}}

{{--                                        <td class="text-center">--}}
{{--                                            {{ $item->total }}--}}
{{--                                        </td>--}}

{{--                                        @if (Auth::user()->can('archives_orders_edit'))--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="{{route('orders.show.items',$item->id)}}" class="text-warning" data-placement="top" data-toggle="tooltip" title="عرض الطلبية"><i class="fa fa-eye fa-fw"></i></a>--}}
{{--                                            </td>--}}
{{--                                        @endif--}}


{{--                                        @if (Auth::user()->can('archives_orders_delete'))--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="javascript:;" class="text-danger delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i class="fa fa-trash fa-fw"></i></a>--}}
{{--                                            </td>--}}
{{--                                        @endif--}}


{{--                                    </tr>--}}
{{--                                @endforeach--}}
{{--                            @endif--}}
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>

    <script>

        $(document).ready( function () {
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

                    url: '{{route("orders.getAllData")}}',
                    type: 'GET',
                    // data:   {
                    //     "workingTime" : $('#workingTime').val()
                    // },
                    "data": function (d) {
                        d.extra_search = $('#workingTime').val();
                        d.address = $('#address').val();
                    }

                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'mobile', name: 'mobile'},
                    {data: 'order_date', name: 'order_date'},
                    {data: 'data', name: 'data'},
                    {data: 'location', name: 'location'},
                    {data: 'total_after', name: 'total_after'},


                        @if (Auth::user()->can('archives_orders_edit'))
                    {
                        data: 'id', name: 'id'
                    },
                        @endif

                        @if (Auth::user()->can('archives_orders_delete'))
                    {
                        data: 'id', name: 'id'
                    },
                    @endif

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
                            // return '1';
                            if (JSON.parse(data).time) {
                                return JSON.parse(data).time.time_from + ' - ' + JSON.parse(data).time.time_to;
                            } else {
                                return      '{{trans('file.ServerError')}}'
                            }


                        },
                        "targets": 3,
                        "className": "text-center",

                    },

                    {

                        "render": function (data, type, row) {
                            if (row.location_data.name) {
                                return row.location_data.name
                            }


                        },
                        "className": "text-center",
                        "targets": 4
                    },
                    {

                        "render": function (data, type, row) {

                            return data;
                        },
                        "className": "text-center",
                        "targets": 5
                    },



                        @if (Auth::user()->can('archives_orders_edit'))
                    {

                        "render": function (data, type, row) {
                            var baseurl = '{{ env('SYSTEM_URL') }}';
                            var a = baseurl+'orders/items' + '/' + row.id;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-eye fa-fw"></i></a>' +
                                '' +
                                ''


                        },
                        "className": "text-center",
                        "targets": 6

                    },
                        @endif

                        @if(Auth::user()->can('archives_orders_delete'))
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
                            "targets": 7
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

                }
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
                var baseurl = window.location.origin;
                var printWindow = window.open(baseurl+'/new/public/printBillings' , 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
                printWindow.addEventListener('load', function () {
                    printWindow.print();
                    printWindow.close();
                }, true);
                // console.log('https://stat.testarapeak.com/printBilling/'+id +'/'+rewared);
            }

            $('.printData').click(function () {
                var id = $(this).data('id');
                printExternal(id);
            });

        });

    </script>
@endsection
