@extends('layouts.new_layout_admin',['sub_title' => 'مجموعة الصلاحيات','is_active'=>'roles'])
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

    <!-- begin:: Content -->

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
        <div class="page-header-actions">
            <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
               data-original-title="{{ trans('panel.AddRoles') }}" href="{{route('roles.create.index')}}">
                <i class="icon md-notifications-add" aria-hidden="true"> {{ trans('panel.AddRoles') }} </i>
            </a>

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
{{--                                <th scope="col"></th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.name') }}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.update') }}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.delete') }}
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

    <!-- end:: Content -->
@endsection

@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>


        <script>
            var table  =  $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                processing: true,
                serverSide: true,
                ajax: {

                    url:  '{{route('roles.all.data')}}',
                    type: 'GET',
                    data: function (d) {


                    }

                },
                columns: [
                    // {data: 'id', name: 'id'},
                    {data: 'name', name: 'name'},
                    {data: 'edit', name: 'edit'},
                    {data: 'id', name: 'id'},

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
                            var path = '{{url('roles/edit')}}' + '/' + row.id;


                            return '' +
                                '   <a href= "' +
                                path +
                                ' " ' +
                                'class="text-warning"><i class="fa fa-edit fa-fw"></i></a>' +
                                '' +
                                ''

                        },
                        "targets": 1,

                        "className": "text-center",
                    },  {

                        "render": function (data, type, row) {

                            {{--var path = '{{url('admin/roles/edit')}}' + '/' + row.id;--}}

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
                        "targets": 2,

                        "className": "text-center",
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
                    url: '{{route('roles.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                    }
                });
            });



        </script>

@endsection

