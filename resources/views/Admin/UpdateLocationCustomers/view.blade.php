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
                        <h1>{{trans('panel.customerManagmentShowCustomer')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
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
                                        {{ trans('panel.customerName') }}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.Lat') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.Lng') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.collegeName') }}
                                    </div>
                                </th>

                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{ trans('panel.buildingNumber') }}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{ trans('panel.apartmentNumber') }}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{ trans('panel.floor') }}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{ trans('panel.additionalDescription') }}
                                    </div>
                                </th>

                                <th scope="col" class="text-danger text-center">
                                    {{--                                    <i class="fa fa-trash fa-fw"></i>--}}
                                    {{ trans('panel.Status') }}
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.min.css">
    <script>
        $('#sms_text').countSms('#sms-counter');
    </script>
    <script>
        $(document).ready(function () {

            var table = $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("delivery/updateCustomerLocationData")}}',
                    type: 'GET',
                    data: function (d) {


                    }

                },
                columns: [
                    {data: 'customer', name: 'customer'},
                    {data: 'latitude', name: 'latitude'},
                    {data: 'longitude', name: 'longitude'},
                    {data: 'compound_name', name: 'compound_name'},
                    {data: 'building_number', name: 'building_number'},
                    {data: 'apartment_number', name: 'apartment_number'},
                    {data: 'floor_number', name: 'floor_number'},
                    {data: 'other_details_new', name: 'other_details_new'},
                    {data: 'status', name: 'status'},
                    // {data: 'block', name: 'block'},
                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "render": function (data, type, row) {
                            return "<p>" +
                                row.customer_addresse.customer.first_name + " " + row.customer_addresse.customer.last_name +
                                "" +
                                "</p>";
                        },
                    },


                    {

                        "render": function (data, type, row) {
                            return "<div class='row' style=''>" +
                                "<div class='col-6'>" +
                                "{{ trans('panel.NewLocation') }} |" +
                                "</div>" +
                                "<div class='col-6'>" +
                                data +
                                "</div>" +
                                "" +

                                "</div>" +
                                "<hr>" +

                                "<div class='row' style=' margin-top: 10px' >" +
                                "<div class='col-6'>" +
                                "{{ trans('panel.OldLocation') }} |" +
                                "</div>" +
                                "<div class='col-6'>" +
                                row.customer_addresse.longitude +
                                "</div>" +
                                "" +

                                "</div>" +
                                ""

                        },
                        "targets": 1,
                        "width": "25%",

                        "className": "text-center",
                    },

                    {

                        "render": function (data, type, row) {
                            return "<div class='row' style=''>" +
                                data +
                                "</div>" +
                                "<hr>" +
                                "<div class='row' style=' margin-top: 10px' >" +
                                row.customer_addresse.latitude +
                                "</div>" +
                                ""

                        },
                        "targets": 2,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            var compound_name_new = '';
                            var compound_name = '';
                            if (data) {
                                compound_name_new = data
                            } else {
                                compound_name_new = "-";
                            }

                            if (row.customer_addresse.compound_name) {
                                compound_name = row.customer_addresse.compound_name
                            } else {
                                compound_name = "-";
                            }
                            var clicks =' ';

                            if(row.status == 0){
                                clicks ="clicks";
                            }

                            return "<div class='row lable-me " +
                                clicks +
                                "' data-title='{{ trans('panel.RecollegeName') }}' " +
                                "data-field='compound_name'  data-id='" +
                               row.id+
                                "' style=''>" +
                                "<lable>" +
                                compound_name_new  +
                                "</lable>" +

                                "</div>" +
                                "<hr>" +
                                "<div class='row' style=' margin-top: 10px' >" +
                                compound_name +
                                "</div>" +
                                ""

                        },
                        "targets": 3,
                        "className": "text-center",

                    },
                    {

                        "render": function (data, type, row) {
                            var building_number = '';
                            var building_number_new = '';
                            if (data) {
                                building_number_new = data
                            } else {
                                building_number_new = "-";
                            }
                            if (row.customer_addresse.building_number) {
                                building_number = data
                            } else {
                                building_number = "-";
                            }
                            var clicks =' ';

                            if(row.status == 0){
                                clicks ="clicks";
                            }

                            return "<div class='row lable-me " +
                                clicks +
                                "' data-title='{{ trans('panel.ReBulidName') }}' " +
                                "data-field='building_number'  data-id='" +
                                row.id+
                                "' style=''>" +
                                "<lable>" +
                                building_number_new  +
                                "</lable>" +

                                "</div>" +
                                "<hr>" +
                                "<div class='row' style=' margin-top: 10px' >" +
                                building_number +
                                "</div>" +
                                ""

                        },
                        "targets": 4,
                        "className": "text-center",

                    }, {

                        "render": function (data, type, row) {
                            var apartment_number = '';
                            var apartment_number_new = '';
                            if (data) {
                                apartment_number_new = data
                            } else {
                                apartment_number_new = "-";
                            }
                            if (row.customer_addresse.apartment_number) {
                                apartment_number = row.customer_addresse.apartment_number
                            } else {
                                apartment_number = "-";
                            }
                            var clicks ='';

                            if(row.status == 0){
                                clicks = 'clicks';
                            }
                            return "<div class='row lable-me  " +
                                clicks +
                                "' data-title='{{ trans('panel.RecollegeNumName') }}' " +
                                "data-field='building_number'  data-id='" +
                                row.id+
                                "' style=''>" +
                                "<lable>" +
                                apartment_number_new  +
                                "</lable>" +

                                "</div>" +
                                "<hr>" +
                                "<div class='row' style=' margin-top: 10px' >" +
                                apartment_number +
                                "</div>" +
                                ""

                        },
                        "targets": 5,
                        "className": "text-center",

                    }, {

                        "render": function (data, type, row) {
                            var floor_number = '';
                            var floor_number_new = '';
                            if (data) {
                                floor_number_new = data
                            } else {
                                floor_number_new = "-";
                            }
                            if (row.customer_addresse.floor_number) {
                                floor_number = row.customer_addresse.floor_number
                            } else {
                                floor_number = "-";
                            }

                            var clicks ='';

                            if(row.status == 0){
                                clicks = 'clicks';
                            }
                            return "<div class='row lable-me  " +
                                clicks +
                                "' data-title='{{ trans('panel.Refloor') }}' " +
                                "data-field='floor_number'  data-id='" +
                                row.id+
                                "' style=''>" +
                                "<lable>" +
                                floor_number_new  +
                                "</lable>" +

                                "</div>" +
                                "<hr>" +
                                "<div class='row' style=' margin-top: 10px' >" +
                                floor_number +
                                "</div>" +
                                ""

                        },
                        "targets": 6,
                        "className": "text-center",

                    }, {

                        "render": function (data, type, row) {
                            var other_details = '';
                            var other_details_new = '';
                            if (data) {
                                other_details_new = data
                            } else {
                                other_details_new = "-";
                            }
                            if (row.customer_addresse.other_details) {
                                other_details = row.customer_addresse.other_details
                            } else {
                                other_details = "-";
                            }

                            var clicks ='';

                            if(row.status == 0){
                                clicks = 'clicks';
                            }
                            return "<div class='row lable-me  " +
                                clicks +
                                "' data-title='{{ trans('panel.Refloor') }}' " +
                                "data-field='other_details'  data-id='" +
                                row.id+
                                "' style=''>" +
                                "<lable>" +
                                other_details_new  +
                                "</lable>" +

                                "</div>" +
                                "<hr>" +
                                "<div class='row' style='  margin-top: 10px' >" +
                                other_details +
                                "</div>" +
                                ""

                        },
                        "targets": 7,
                        "className": "text-center",

                    }, {

                        "render": function (data, type, row) {


                            if (data == 0) {
                                return "    <div class=\"btn-group\" role=\"group\" aria-label=\"Basic example\">" +
                                    "<button type=\"button\" data-status='1'  data-id='" +
                                    row.id +
                                    "'  class='btn btn-primary\ udateStatuse'>{{ trans('panel.Agree') }}</button>" +
                                    " <button type=\"button\" data-status='2'  data-id='" +
                                    row.id +
                                    "' class='btn btn-danger\ udateStatuse'>{{ trans('panel.DisAgree') }}</button>" +
                                    "    </div>" +
                                    ""
                            }else if(data ==1){
                                return "{{ trans('panel.OKAgree') }} ";
                            }else{
                                return "{{ trans('panel.OKDisAgree') }} ";
                            }
                        },
                        "targets": 8,
                        "className": "text-center",

                    }

                    {{--    "render": function (data, type, row) {--}}
                    {{--        var message = ' {{trans("file.Delete")}}';--}}
                    {{--        return ' <a href="javascript:;" class="text-danger delete-confirm" data-message="' +--}}
                    {{--            message +--}}
                    {{--            ' " data-id="' +--}}
                    {{--            data +--}}
                    {{--            '"><i class="fa fa-trash fa-fw"></i></a>' +--}}
                    {{--            '' +--}}
                    {{--            '' +--}}
                    {{--            '' +--}}
                    {{--            ''--}}


                    {{--    },--}}
                    {{--    "className": "text-center",--}}
                    {{--    "targets": 10--}}
                    {{--},--}}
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
            $('.dataTable').on('click', '.clicks', function (e) {
                var t = $(this);
                var field = $(this).data('field');
                var title = $(this).data('title');
                var id = $(this).data('id');
                swal({
                    title: title,
                    input: 'text',
                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: false,
                    confirmButtonText: '{{trans("panel.save")}}',
                    showLoaderOnConfirm: true,
                    preConfirm: (value) => {

                        if (value ) {
                            $.ajax({
                                url: '{{ route('delivery.liveUpdate') }}',
                                type: 'post',
                                data: {
                                    'id': id,
                                    'field': field,
                                    'value': value,
                                },
                                success: function (data) {
                                    if (data == -1) {
                                        swal.showValidationMessage(
                                            '{{ trans('panel.InternalErrors') }}'
                                        );
                                        return false;
                                    } else {
                                        t.find('lable').text(data);
                                    }


                                }
                            });
                        } else {
                            swal.showValidationMessage(
                                '{{ trans('panel.EnterValue') }}'
                            );
                            return false;
                        }

                    },
                    allowOutsideClick: () => !swal.isLoading()
                }).then((result) => {

                });
            });
            var t;
            $(".dataTable").on("click", ".udateStatuse", function (e) {
                e.preventDefault();
                t = $(this);
                var message = '{{ trans('panel.ChangeStatus') }} ';
                $('#delModal .modal-header h3').html(message);
                $('#delModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
                $('#delModal').modal('show');
            });

            $('#btnYes1').click(function () {
                var id = $(t).data('id');
                var status = $(t).data('status');


                $.ajax({
                    type: 'post',
                    url: '{{route('delivery.updateLocation')}}',
                    data: {
                        'id': id,
                        'status': status,
                    },
                    success: function (data) {
                        if(data == 1){
                            location.reload();
                        }else {
                            alert("{{ trans('panel.InternalErrors') }}")
                        }


                    }
                });
            });


        });

    </script>
@endsection

