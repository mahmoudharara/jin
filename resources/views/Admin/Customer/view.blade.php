@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">

    <style>
        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(-115px) !important;
        }

        .sub_menu_autocomplate {
            position: absolute;
            top: 100%;
            z-index: 1;
            background-color: #f5f5f5;
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 6px 0 rgba(0, 0, 6, 0.08);
            overflow: hidden;
            height: 163px;
            overflow-y: scroll;
            display: none;
            transform: translateY(5px);
        }

        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(0px);
        }

        .sub_menu_autocomplate li:not(:last-of-type) {
            border-bottom: 1px solid #eee;
        }

        .sub_menu_autocomplate li {
            padding: 10px;
            cursor: pointer;
        }
    </style>
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.customerManagmentShowCustomer')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav clearfix d-block">
                {{--                --}}
                @if (Auth::user()->can('customer_send_notification'))
                    <div class="btn-top mr-auto float-left">
                        <a href="javascript:;" class="btn btn-primary check_all_btn">{{trans('panel.sendNotification')}}</a>
                    </div>
                @endif

                {{--                &nbsp;--}}
                &nbsp; @if (Auth::user()->can('customer_send_message'))
                    <div class="btn-top1 mr-auto ml-2 float-left">
                        <a href="javascript:;" class="btn btn-success check_all_btn_sms">{{trans('panel.sendSms')}}</a>
                    </div>
                @endif

            </nav>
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
                                <th scope="col">
                                    <input type="checkbox" id="checkAll">
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.name')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    @if (Auth::user()->role_id == 4 ||Auth::user()->role_id == 5 )

                                        <div class="table-header">
                                            {{trans('panel.mobile')}}
                                        </div>
                                    @endif
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.deviceType')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.applicationVersion')}}
                                    </div>
                                </th>

                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.area')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.registerDate')}}
                                    </div>
                                </th>

                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.deviceType')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.DeviceVersion')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.AppLanguage')}}
                                    </div>
                                </th>
                                @if (Auth::user()->can('custumer_operation'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-edit fa-fw"></i>
                                    </th>
                                    <th scope="col" class="text-center">
                                        <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>
                                    </th>
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif

                            </tr>
                            </thead>
                            {{--                            <tbody>--}}
                            {{--                            @if(empty($data))--}}
                            {{--                                <tr class="text-center"><td colspan="6">Ù„Ø§ ÙŠÙˆØ¬Ø¯ Ø¨ÙŠØ§Ù†Ø§Øª Ù„Ø¹Ø±Ø¶Ù‡Ø§</td></tr>--}}
                            {{--                            @else--}}
                            {{--                                @foreach($data as $item)--}}
                            {{--                                    <tr id="{{ $item->id }}">--}}
                            {{--                                        <th scope="row">--}}
                            {{--                                            <input type="checkbox" name='customer_box[]' id="customer_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>--}}
                            {{--                                        <td class="text-center">--}}
                            {{--                                            {{$item->first_name . ' '.$item->last_name }}--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            {{$item->mobile }}--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            {{$item->type == 1 ? 'Android' : 'IOS' }}--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            {{$item->version_name }}--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">--}}
                            {{--                                            {{ $item->active == 1 ? 'Ù…ÙØ¹Ù„' : 'ØºÙŠØ± Ù…ÙØ¹Ù„' }}--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            {{ $item->created_at->diffForHumans() }}--}}
                            {{--                                        </td>--}}

                            {{--                                        --}}{{----}}{{--<td class="text-center ordered_item">--}}
                            {{--                                            {{ $item->ordered }}--}}
                            {{--                                        </td>--}}
                            {{--                                        <td class="text-center">--}}
                            {{--                                            <a href="{{route('customer.edit',$item->id)}}" class="text-warning"><i class="fa fa-edit fa-fw"></i></a>--}}

                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            <a href="javascript:;" class="status_msg active-confirm" data-message="{{$item->active}}" data-id="{{$item->id}}" data-placement="top" data-toggle="tooltip" title="ØªÙØ¹ÙŠÙ„ ÙˆØ§Ù„ØºØ§Ø¡ ØªÙØ¹ÙŠÙ„">--}}
                            {{--                                                <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />--}}
                            {{--                                            </a>--}}
                            {{--                                        </td>--}}

                            {{--                                        <td class="text-center">--}}
                            {{--                                            <a href="javascript:;" class="text-danger delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i class="fa fa-trash fa-fw"></i></a>--}}
                            {{--                                        </td>--}}
                            {{--                                    </tr>--}}
                            {{--                                @endforeach--}}
                            {{--                            @endif--}}
                            {{--                            </tbody>--}}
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
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>Ã—</a>
                </div>
                <div class='modal-body'>
                    <form class="add-form" action="{{route('notification.send')}}" method="POST"
                          enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="device">{{trans('panel.deviceType')}}</label>
                                            <select title="lang" name="device" id="device" class="form-control">
                                                <option value="3">{{trans('panel.all')}}</option>
                                                <option value="1">Android</option>
                                                <option value="2">IOS</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="uses">{{trans('panel.notifySender')}}</label>
                                            <select title="lang" name="uses" id="uses" class="form-control">
                                                <option value="3">{{trans('panel.all')}}</option>
                                                <option value="1">{{trans('panel.userAr')}}</option>
                                                <option value="2">{{trans('panel.userTr')}}</option>
                                                {{-- <option value="4">Ø§Ù„Ø£ÙƒØ«Ø± Ù†Ø´Ø§Ø·</option>--}}
                                            </select>
                                            <br>
                                            <input title="num" class="hidden form-control" name="num" type="number" placeholder="Ø§Ù„Ø¹Ø¯Ø¯">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="type">{{trans('panel.link')}}</label>
                                            <select title="lang" name="type" id="type" class="form-control">
                                                <option value="1">{{trans('panel.vegetables')}}</option>
                                                <option value="2">{{trans('panel.fruits')}}</option>
                                                <option value="6">{{trans('panel.Market')}}</option>
                                                <option value="5">{{trans('panel.SpecificItem')}}</option>
                                                <option value="3">{{trans('panel.offers')}}</option>
                                                <option value="4">{{trans('panel.outLink')}}</option>
                                            </select>
                                            <br>
                                            <input title="url" class="hidden form-control" name="url" type="url"
                                                   placeholder="{{trans('panel.link')}}">
                                            <div class="row  categoryRow hidden" style="margin-top: 10px">
                                                <div class="col">
                                                    <div class="form-group">

                                                        <select class="form-control" id="category" name="category_id">
                                                            <option value="0" selected
                                                                    disabled>{{trans('panel.category')}}...
                                                            </option>

                                                            {{--                                                <option--}}
                                                            {{--                                                    {{ old('category_id') == 4 ? 'selected' : '' }} value="4">Ø§Ù„Ù…Ø§Ø±ÙƒØª</option>--}}
                                                            @foreach($categories as $category)
                                                                @if($category->id > 3)
                                                                    <option
                                                                        {{ old('category_id') == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{$category->name_ar}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row  itemRow hidden" style="margin-top: 10px">
                                                <div class="col">
                                                    <div class="form-group inputsw bgblack">

                                                        <input type="text" class="input_future_message form-control"
                                                               data-id="">
                                                        <input type="hidden" class="item_id form-control" id="item_id"
                                                               data-id="" name="item_id">
                                                        <div class="sub_menu_autocomplate ">
                                                            <ul id="itemAjx">

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="titleTr">{{trans('panel.notificationText')}}</label>
                                            <input class="form-control" id="titleTr" name="title"
                                                   required >
                                        </div>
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
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>Ã—</a>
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
            var table = $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("customer/all2")}}',
                    type: 'GET',
                    data: function (d) {


                    }

                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'full_name', name: 'full_name'},
                    {data: 'mobile', name: 'mobile'},
                    {data: 'type', name: 'type'},
                    {data: 'version_name', name: 'version_name'},
                    {data: 'active', name: 'active'},
                    {data: 'region', name: 'region'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'model', name: 'model'},
                    {data: 'version', name: 'version'},
                    {data: 'lang', name: 'lang'},
                        @if (Auth::user()->can('custumer_operation'))
                    {
                        data: 'id', name: 'id'
                    },
                    {data: 'block', name: 'block'},
                    {data: 'id', name: 'id'},
                    @endif

                ],

                "columnDefs": [{
                    "targets": 0,
                    "orderable": false,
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
                    }, {

                        "render": function (data, type, row) {
                            @if (Auth::user()->role_id == 4 ||Auth::user()->role_id == 5 )

                                return data;
                            @else
                                return '';
                            @endif

                        },
                        "targets": 2,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "Android";
                            } else {
                                return "IOS";
                            }

                        },
                        "className": "text-center",
                        "targets": 3
                    },
                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 4,
                        "className": "text-center",

                    },

                    {

                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "{{trans('panel.isActive')}} ";
                            } else {
                                return "{{trans('panel.isUnActive')}} ";
                            }

                        },
                        "className": "text-center",
                        "targets": 5
                    },

                    {

                        "render": function (data, type, row) {

                            return data;


                        },
                        "targets": 8,
                        "className": "text-center",

                    },

                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 9,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            return data;

                        },
                        "targets": 10,
                        "className": "text-center",

                    },


                        @if (Auth::user()->can('custumer_operation'))
                    {

                        "render": function (data, type, row) {
                            var a = '{{ url('') }}/customer/edit/' + data;


                            return '' +
                                '   <a href= "' +
                                a +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-edit fa-fw"></i></a>' +
                                '' +
                                ''

                        },
                        "className": "text-center",
                        "targets": 11
                    },
                    {

                        "render": function (data, type, row) {
                            var image;

                            if (data.active == 1) {
                                image = '{{asset('new_assets/images/stop-fill.png')}}';
                            } else {
                                image = '{{asset('new_assets/images/stop.png')}}';
                            }
                            return '' +
                                '<input type="hidden" class="id_hidden" value="' + data.id + '">' +
                                '<input type="hidden" class="status" value="' + data.active + '">' +
                                '<a href="javascript:;" class="status_msg active-confirm" data-message="' +
                                data.id +
                                '" data-id="' +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<img src="' +

                                image +
                                '" alt="Stop" width="16" />' +
                                ' </a>'


                        },
                        "className": "text-center",
                        "targets": 12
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
                        "className": "text-center",
                        "targets": 13
                    },

                    @endif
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

            $('.dataTables_filter input').unbind();
            $('.dataTables_filter input').bind('keyup', function (e) {
                if (e.keyCode == 13) {
                    table.search(this.value).draw();
                }
            });
        });
    </script>

    <script>

        $(document).ready(function () {
            $("#checkAll").change(function(){  //"select all" change
                $(".checkboxes").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
            });

            //".checkbox" change
            $('.checkboxes').change(function(){
                //uncheck "select all", if one of the listed checkbox item is unchecked
                if(false == $(this).prop("checked")){ //if this item is unchecked
                    $("#checkAll").prop('checked', false); //change "select all" checked status to false
                }
                //check "select all" if all checkbox items are checked
                if ($('.checkboxes:checked').length == $('.checkbox').length ){
                    $("#checkAll").prop('checked', true);
                }
            });


            $('.input_future_message').keyup(function () {
                // $('.sub_menu_autocomplate').addClass('active')
                var self = $(this);

                if (self.val() != '') {
                    $.ajax({
                        url: '{{url('items/getToSelect')}}',
                        type: 'GET',

                        data: {key: self.val()},

                        success: function (data) {
                            var results = data;
                            html = [];
                            jQuery.each(results, function (i, e) {
                                var image = '{{url("imageItem/50x50/")}}' + '/' + e.image;
                                html.push('<li data-id=' + e.id + '> <img src=' + image + ' width="50">' + e.name + ' </li>');
                            });

                            $('#itemAjx').html(html);
                            $('.sub_menu_autocomplate').addClass('active')
                        }
                    });


                } else {
                    $('.sub_menu_autocomplate').removeClass('active')
                }
            });
            $(document).on('click', '.sub_menu_autocomplate li', function () {
                $('.sub_menu_autocomplate').removeClass('active');
                var text = $(this).text();
                var id = $(this).data('id');


                $('.input_future_message').val(text.trim());
                $('.item_id').val(id);
                $('.input_future_message').attr("data-id", id);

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
                            $(t).parent().parent().find('.res_status').removeClass('text-primary').addClass('text-danger').text('ØºÙŠØ± Ù…ÙØ¹Ù„');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                            // location.reload();
                        } else if (data == 1) {
                            $(t).parent().parent().find('.res_status').removeClass('text-danger').addClass('text-primary').text('Ù…ÙØ¹Ù„');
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
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').addClass('hidden');

                } else if ($(this).val() == 6) {
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').removeClass('hidden');
                    $('.itemRow').addClass('hidden');
                } else if ($(this).val() == 5) {
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').removeClass('hidden');

                } else {
                    $('input[name=url]').addClass('hidden');
                    $('.categoryRow').addClass('hidden');
                    $('.itemRow').addClass('hidden');
                }
            });

            $('#Send_Not').click(function () {
                var id = [];
                $('input[name="customer_box[]"]:checked').each(function () {
                    id.push($(this).val());
                });

                var title = $('input[name=title]').val();
                alert(title);
                var msg = $('textarea[name=message]').val();
                var type = $('select[name=type]').val();
                var url = $('input[name=url]').val();
                var category = $('#category').val();
                var item_id = $('.item_id').val();
                var device = $('#device').val();
                var uses = $('#uses').val();

                var fd = new FormData();
                var files = $('#input-file-now')[0].files[0];
                fd.append('image', files);
                fd.append('msg', msg);
                fd.append('title', title);
                fd.append('type', type);
                fd.append('url', url);
                fd.append('ids', id);
                fd.append('item_id', item_id);
                fd.append('category', category);
                fd.append('uses', uses);
                fd.append('device', device);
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
                    var msg = "<div class='alert alert-danger'>Ø§Ù„Ø±Ø¬Ø§Ø¡ Ø§Ø¯Ø®Ø§Ù„ Ù†Øµ Ø§Ù„Ø±Ø³Ø§Ù„Ø©<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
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

