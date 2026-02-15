@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <style>
        /*.dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_paginate, .dataTables_wrapper .dataTables_info {*/
        /*    margin: 10px;*/
        /*    margin-left: -415px!important;*/
        /*    margin-right: -432px!important;*/
        /*}*/
    </style>
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.customerManagmentShowSalse')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
                <div class="row">
                    <div class="col-1">
                        {{ trans('panel.date') }}
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control" name="daterange">
                        <input type="hidden" name="start" value="">
                        <input type="hidden" name="end" value="">
                    </div>

                    <div class="col-3 ml-2">
                        <button class="btn btn-primary" id="ss" type="button">{{ trans('panel.search') }}</button>
                    </div>
                </div>


            <div class="tab-content" id="nav-tabContent">

                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable" cellspacing="10">
                            <thead>
                            <tr>

{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        --}}{{--                                        {{trans('panel.name')}}--}}
{{--                                    صورة الصنف--}}
{{--                                    </div>--}}
{{--                                </th>--}}

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}

                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.Category')}}

                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.TotalSales')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.unit')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.remindAmount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.actions')}}

                                    </div>
                                </th>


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
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('new_assets/js/messageCount.js') }}"></script>
    <script src="{{ asset('global/vendor/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('global/js/Plugin/dropify.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $('#sms_text').countSms('#sms-counter');
    </script>
    <script>
        $(document).ready(function () {
            $('input[name="daterange"]').daterangepicker({
                opens: 'left',
                locale: {
                    format: 'YYYY-MM-DD',
                },
                maxDate : "{{ date('y-m-d') }}",
                autoApply: true,

            }, function(start, end, label) {
                $('input[name="start"]').val(start.format('YYYY-MM-DD'));
                $('input[name="end"]').val(end.format('YYYY-MM-DD'));
            });
            $('.dropify').dropify();
            let table = $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable

                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("sales/all")}}',
                    type: 'POST',
                    data: {
                        start : $('input[name="start"]').val(),
                        end : $('input[name="end"]').val(),
                    }

                },
                columns: [

                    {data: 'name', name: 'name'},
                    @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                    {data: 'category.name_ar', name: 'category.name_ar'},

                    @else
                    {data: 'category.name_tr', name: 'category.name_tr'},

                    @endif
                    {data: 'sales', name: 'sales'},
                    {data: 'units_name', name: 'units_name'},
                    {data: 'quantity', name: 'quantity'},
                    {data: 'id', name: 'id'},
                    // {data: 'type', name: 'type'},
                    // {data: 'version_name', name: 'version_name'},
                    // {data: 'active', name: 'active'},
                    // {data: 'region', name: 'region'},
                    // {data: 'created_at', name: 'created_at'},
                    // {data: 'id', name: 'id'},
                    // {data: 'block', name: 'block'},
                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 0,

                        "className": "text-center",
                    },

                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 1,

                        "className": "text-center",
                    },
                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 2,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            return data;
                        },
                        "className": "text-center",
                        "targets": 3
                    },
                    {

                        "render": function (data, type, row) {
                            return data;
                        },
                        "className": "text-center",
                        "targets": 4
                    },
                    {

                        "render": function (data, type, row) {
                            let url = '{{ env('SYSTEM_URL') }}';
                            var a = url+'sales/orderItem/' + row.id;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-eye fa-fw"></i></a>' +
                                '' +
                                ''

                        },
                        "className": "text-center",
                        "targets":5
                    },
                   ],
                {{--        },--}}
                {{--        "className": "text-center",--}}
                {{--        "targets": 5--}}
                {{--    }, {--}}

                {{--        "render": function (data, type, row) {--}}
                {{--            var a = 'http://pazarcp.com/new/public/customer/edit/' + data;--}}


                {{--            return '' +--}}
                {{--                '   <a href= "' +--}}
                {{--                a +--}}
                {{--                ' " ' +--}}
                {{--                'class="text-warning"><i class="fa fa-edit fa-fw"></i></a>' +--}}
                {{--                '' +--}}
                {{--                ''--}}

                {{--        },--}}
                {{--        "className": "text-center",--}}
                {{--        "targets": 8--}}
                {{--    },--}}
                {{--    {--}}

                {{--        "render": function (data, type, row) {--}}
                {{--            var image;--}}

                {{--            if (data.active == 1) {--}}
                {{--                image = '{{asset('new_assets/images/stop-fill.png')}}';--}}
                {{--            } else {--}}
                {{--                image = '{{asset('new_assets/images/stop.png')}}';--}}
                {{--            }--}}
                {{--            return '' +--}}
                {{--                '<input type="hidden" class="id_hidden" value="' + data.id + '">' +--}}
                {{--                '<input type="hidden" class="status" value="' + data.active + '">' +--}}
                {{--                '<a href="javascript:;" class="status_msg active-confirm" data-message="' +--}}
                {{--                data.id +--}}
                {{--                '" data-id="' +--}}
                {{--                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +--}}
                {{--                '<img src="' +--}}

                {{--                image +--}}
                {{--                '" alt="Stop" width="16" />' +--}}
                {{--                ' </a>'--}}


                {{--        },--}}
                {{--        "className": "text-center",--}}
                {{--        "targets": 9--}}
                {{--    },--}}
                {{--    {--}}

                {{--        "render": function (data, type, row) {--}}
                {{--            var message = ' {{trans("file.Delete")}}';--}}
                {{--            return ' <a href="javascript:;" class="text-danger delete-confirm" data-message="' +--}}
                {{--                message +--}}
                {{--                ' " data-id="' +--}}
                {{--                data +--}}
                {{--                '"><i class="fa fa-trash fa-fw"></i></a>' +--}}
                {{--                '' +--}}
                {{--                '' +--}}
                {{--                '' +--}}
                {{--                ''--}}


                {{--        },--}}
                {{--        "className": "text-center",--}}
                {{--        "targets": 10--}}
                {{--    },--}}
                {{--],--}}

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

                }
            });

            $('#ss').click(function () {
                if($('input[name="start"]').val() != ""){
                    table.ajax.reload();
                }else{
                    alert("اختر التاريخ")
                }

            });
        });
    </script>

    <script>

        $(document).ready(function () {
            $('.input-daterange input').each(function() {
                $(this).datepicker('clearDates');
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
                    url: '{{route('customer.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                    }
                });
            });


            /********** Activated or Deactavated ************/
            $(".dataTable").on("click", ".active-confirm", function (e) {
                e.preventDefault();
                t = $(this);
                var message;
                if ($(this).data('message') == 1) message = '{{trans('file.Deactivation')}}'; else message = '{{trans('file.Activation')}}';
                $('#myModal .modal-header h3').html(message);
                $('#myModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
                $('#myModal').modal('show');

            });
            $('#active_btn').click(function () {

                // var id = $(t).data('id');
                var id = $(t).parent().find('.id_hidden').val();

                var status = $(t).parent().find('.status').val();
                // var status = $(t).data('message');

                $.ajax({
                    type: 'post',
                    url: '{{route('customer.activation')}}',
                    data: {
                        'id': id,
                        'active': status
                    },
                    success: function (data) {
                        $(t).data('message', data);
                        if (data == 0) {
                            $(t).parent().parent().find('.res_status').removeClass('text-primary').addClass('text-danger').text('غير مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                            // location.reload();
                        } else if (data == 1) {
                            $(t).parent().parent().find('.res_status').removeClass('text-danger').addClass('text-primary').text('مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop-fill.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                            // location.reload();
                        }
                    }
                });
            });


            $('.check_all_btn').on("click", function (e) {
//alert('sss');
                t = $(this);
                var id = [];
                $('input[name="customer_box[]"]:checked').each(function () {
                    id.push($(this).val());
                });
                if (id.length <= 0) {
                    var err_msg = "{{trans('file.noSelected_msg')}}";
                    var msg = "<div class='alert alert-danger'>" + err_msg + "<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                    $('.error_msg').html(msg);
                } else {
                    $('#NotfiyModal').modal('show');
                }
            });

            $('select[name=type]').change(function () {
                if ($(this).val() == 4) {
                    $('input[name=url]').removeClass('hidden');
                } else {
                    $('input[name=url]').addClass('hidden');
                }
            });

            $('#Send_Not').click(function () {
                var id = [];
                $('input[name="customer_box[]"]:checked').each(function () {
                    id.push($(this).val());
                });

                var msg = $('textarea[name=message]').val();
                var type = $('select[name=type]').val();
                var url = $('input[name=url]').val();
                var fd = new FormData();
                var files = $('#input-file-now')[0].files[0];
                fd.append('image', files);
                fd.append('msg', msg);
                fd.append('type', type);
                fd.append('url', url);
                fd.append('ids', id);
                // {
                //     'ids': id,
                //     'msg': msg,
                //     'type': type,
                //     'url': url,
                // }
                if (msg == '') {
                    alert('noe');
                } else {
                    $.ajax({
                        type: 'post',
                        url: '{{route('notification.ajax.send')}}',
                        data: fd,
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            //$('form').reset();
                            alert('success');
                            $('#NotfiyModal').modal('hide');
                            location.reload();
                        }
                    });
                }

            });


            /**************** SMS *****************/
            $('.check_all_btn_sms').on("click", function (e) {
//alert('sss');
                t = $(this);
                var id = [];
                $('input[name="customer_box[]"]:checked').each(function () {
                    id.push($(this).val());
                });
                if (id.length <= 0) {
                    var err_msg = "{{trans('file.noSelected_msg')}}";
                    var msg = "<div class='alert alert-danger'>" + err_msg + "<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                    $('.error_msg').html(msg);
                } else {
                    $('#SMSModal').modal('show');
                }
            });

            $('#Send_SMS').click(function () {
                var id = [];
                $('input[name="customer_box[]"]:checked').each(function () {
                    id.push($(this).val());
                });

                var msg = $('textarea[name=sms_text]').val();

                if (msg == '') {
                    var msg = "<div class='alert alert-danger'>الرجاء ادخال نص الرسالة<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                    $('.error_msg_modal').html(msg);
                } else {
                    $.ajax({
                        type: 'post',
                        url: '{{route('system.sms.modal.send')}}',
                        data: {
                            'ids': id,
                            'msg': msg,
                        },
                        success: function (data) {
                            //$('form').reset();
                            var msg = "<div class='alert alert-success'>" + data + "<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                            $('.error_msg_modal').html(msg);
                            //console.table(data);
                            setTimeout(function () {
                                $('#SMSModal').modal('hide');
                                $('textarea[name=sms_text]').val("");
                                location.reload();
                            }, 1500);

                        }
                    });
                }

            });
        });

    </script>
@endsection

