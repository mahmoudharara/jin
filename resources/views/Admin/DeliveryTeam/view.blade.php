@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">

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
                        <h1>{{trans('panel.DeliveryManagement')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">
                <div class="btn-top mr-auto mb-2">
                    <a href="{{route('delivery.add')}}" class="btn btn-primary">{{trans('panel.addNewDelivery')}}</a>
                    <a href="{{route('delivery.map')}}" class="btn btn-success">{{trans('panel.DeliveryMap')}}</a>

                </div>
            </nav>
            {{--            <nav class="page-nav clearfix d-block">--}}
            {{--                <div class="btn-top mr-auto float-left">--}}
            {{--                    <a href="javascript:;" class="btn btn-primary check_all_btn">{{trans('panel.sendNotification')}}</a>--}}
            {{--                </div>--}}
            {{--                &nbsp;--}}
            {{--                &nbsp;--}}
            {{--                <div class="btn-top1 mr-auto ml-2 float-left">--}}
            {{--                    <a href="javascript:;" class="btn btn-success check_all_btn_sms">{{trans('panel.sendSms')}}</a>--}}
            {{--                </div>--}}
            {{--            </nav>--}}
            <br>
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
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.name')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.mobile')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.type')}}
                                    </div>
                                </th>


                                <th scope="col" class="text-danger text-center">
                                    <i class="fa fa-edit fa-fw"></i>
                                </th>
{{--                                <th scope="col" class="text-center">--}}
{{--                                    <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>--}}
{{--                                </th>--}}
                                <th scope="col" class="text-danger text-center">
                                    <i class="fa fa-trash fa-fw"></i>
                                </th>
                            </tr>
                            </thead>

                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class='modal fade modal-fade-in-scale-up' id='NotfiyModal'>
        <div class='modal-dialog modal-lg'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h3>{{trans('panel.sendNotification')}}</h3>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                </div>
                <div class='modal-body'>
                    <form class="add-form" action="{{route('notification.send')}}" method="POST"
                          enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.link')}}</label>
                                            <select title="lang" name="type" id="type" class="form-control">
                                                <option value="1">{{trans('panel.vegetables')}}</option>
                                                <option value="2">{{trans('panel.fruits')}}</option>
                                                <option value="3">{{trans('panel.offers')}}</option>
                                                <option value="4">{{trans('panel.outLink')}}</option>
                                            </select>
                                            <br>
                                            <input title="url" class="hidden form-control" name="url" type="url"
                                                   placeholder="{{trans('panel.link')}}">
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.notificationText')}}</label>
                                            <textarea rows="8" class="form-control" id="nameTr" name="message"
                                                      required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <div class="upload-image">
                                                <h4>{{trans('panel.uplodeImage')}}</h4>
                                                <div class="form-group">
                                                    <input type="file" name="image" id="input-file-now" class="dropify"
                                                           value="" data-plugin="dropify" data-default-file=""/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </form>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='Send_Not'
                            class="btn btn-success waves-effect waves-classic">{{trans('panel.send2')}}</button>
                    <button type="button" class="btn btn-danger waves-effect waves-classic"
                            data-dismiss="modal">{{trans('panel.cancel')}}
                    </button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class='modal fade modal-fade-in-scale-up' id='SMSModal'>
        <div class='modal-dialog modal-lg'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h3>{{trans('panel.sendSms')}}</h3>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                </div>

                <div class='modal-body'>
                    <div class="error_msg_modal">

                    </div>
                    <form class="add-form" action="{{route('system.sms.post.send')}}" method="POST"
                          enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12">

                                <div class="col">
                                    <div class="form-group">
                                        <label for="sms_text">{{trans('panel.smsText')}}</label>
                                        <textarea dir="rtl" id="sms_text" name="sms_text" class="form-control"
                                                  rows="5"></textarea>
                                    </div>
                                    <div id="sms-counter">
                                        <span>{{trans('panel.language')}} : <span class="encoding"></span></span>
                                        &nbsp;
                                        <span>{{trans('panel.smsNumber')}}: <span class="messages"></span></span>
                                        &nbsp;
                                        <span>{{trans('panel.remainingCharacters')}}: <span
                                                class="remaining"></span></span>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </form>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='Send_SMS'
                            class="btn btn-success waves-effect waves-classic">{{trans('panel.send2')}}</button>
                    <button type="button" class="btn btn-danger waves-effect waves-classic"
                            data-dismiss="modal">{{trans('panel.cancel')}}
                    </button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@endsection




@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('new_assets/js/messageCount.js') }}"></script>
    <script src="{{ asset('global/vendor/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('global/js/Plugin/dropify.js') }}"></script>
    <script>
        $('#sms_text').countSms('#sms-counter');
    </script>
    <script>
        $(document).ready(function () {
            $('.dropify').dropify();
            $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("delivery/all2")}}',
                    type: 'GET',
                    data: function (d) {


                    }

                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'full_name', name: 'full_name'},
                    {data: 'mobile', name: 'mobile'},
                    {data: 'type', name: 'type'},
                    {data: 'id', name: 'id'},
                    // {data: 'block', name: 'block'},
                    {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width":10,
                        "render": function (data, type, row) {
                            return "   <input type='checkbox' name='customer_box[]' id='customer_box' class='checkboxes' value='" +
                                data +
                                "' title='ch' />";
                        },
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
                            if(data == 1){
                                return "{{ trans('panel.all') }}";


                            }else if(data == 2){
                                return "{{ trans('panel.delivery') }}";
                            }else if(data == 3){
                                return "{{ trans('panel.maker') }}";
                            }

                            return data;
                        },
                        "targets": 3,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            var a = '{{ env('SYSTEM_URL') }}'+'delivery/edit/' + data;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-edit fa-fw"></i></a>' +
                                '' +
                                ''

                        },
                        "width":15,
                        "className": "text-center",
                        "targets": 4
                    },

                    {

                        "render": function (data, type, row) {
                            var message = ' {{trans("file.Delete")}}';
                            return ' <a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                message +
                                ' " data-id="' +
                                data +
                                '"><i class="fa fa-trash fa-fw"></i></a>' +
                                '' +
                                '' +
                                '' +
                                ''


                        },
                        "width":15,
                        "className": "text-center",
                        "targets": 5
                    },
                ],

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
        });
    </script>

    <script>

        $(document).ready(function () {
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
                    url: '{{route('delivery.delete')}}',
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
                    url: '{{route('delivery.activation')}}',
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

        });

    </script>
@endsection

