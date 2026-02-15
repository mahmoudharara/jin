@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.min.css">
    <style>
        .lable-fet {
            padding: 0 !important;
            border: none !important;
            background: none !important;
        }

        .lable-fet select {
            margin: 0;
            font-weight: normal;
            border-radius: 7px;
            padding: 3px 10px;
            border: 1px solid #8E98A7;
            font-size: 14px;
            height: 30px;
        }

        .lable-color {
            background: #fbfbfb;
            padding: 15px;
            color: #086577;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;

        }

        .alert-danger {

            width: 100%;
        }
    </style>
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{ trans('panel.ItemsStoresManage') }} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="panel-me">
                    <div class="row ">
                        <div class="col-3" style="margin: auto">

{{--                            <div class=" lable-me">--}}
{{--                                <h6>رقم الطلبية </h6>--}}
{{--                            </div>--}}

                            <div class=" lable-me">
                                <h6>{{ trans('panel.itemName') }} </h6>
                            </div>
                            <div class=" lable-me">
                                <h6>{{ trans('panel.unit') }}  </h6>
                            </div>

                            <div class=" lable-me">
                                <h6>{{ trans('panel.TotalProcesses') }}</h6>
                            </div>
                        </div>
                        <div class="col-3" style="margin: auto">

{{--                            <div class="lable-color clr-t">--}}
{{--                                <h6>{{$orders->order_id}}</h6>--}}
{{--                            </div>--}}
                            <div class="lable-color clr-t">
                                <h6>{{$item->name_ar}}</h6>
                            </div>
                            <div class="lable-color clr-t">
                                <h6>{{$item->unit_name_ar}}</h6>
                            </div>

                            <div class="lable-color me-clr">
                                <h6>{{$count}} </h6>
                            </div>
                        </div>
                        <div class="col-2" style="margin: auto">

                            <div class="lable-me ">
                                <h6>{{ trans('panel.remindAmount') }} </h6>
                            </div>

                            <div class="lable-me  ">
                                <h6>{{ trans('panel.AvgPriceSales') }} </h6>
                            </div>
                        </div>
                        <div class="col-3" style="margin: auto">

                            <div class="lable-color clr-t">
                                <h6>{{$remidAmount}} </h6>
                            </div>

                            <div class="lable-color me-clr">
                                <h6>{{$avrage}}</h6>
                            </div>
                        </div>
                    </div>

                </div>


            </div>

        </div>
        <div class="row">
{{--            --}}
            @if (Auth::user()->can('stores_add_transaction'))
                <div class="btn-top mr-auto float-left">
                    <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#myModalTransaction">
                        {{ trans('panel.AddMovement') }}
                    </a>
                </div   >
            @endif
            <div class="btn-top mr-5 float-left">
                <a href="#" class="btn btn-primary deleteMovement"   >
                    {{ trans('panel.deleteMovement') }}
                </a>
            </div   >
        </div>
        <div class='modal fade modal-fade-in-scale-up' id='myModalTransaction'>
            <div class='modal-dialog'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h3>{{ trans('panel.AddMovementSore') }} </h3>
                        <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    </div>
                    <div class='modal-body'>
                        <div class="row errors">

                        </div>
                        <div class="alert alert-warning hidden" role="alert">
                           {{ trans('panel.NoStoreQuantity') }}
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="category">{{ trans('panel.MovementsSores') }} </label>
                                    <select class="form-control" id="transaction" name="transaction">
                                        <option value="0" selected disabled>{{ trans('panel.MovementType') }} ...
                                        </option>
                                        @foreach($transactions as $transaction)

                                            <option value="{{$transaction->id}}">{{$transaction->name_ar}} </option>

                                        @endforeach

                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row hidden location">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="category">{{ trans('panel.InStore') }} </label>
                                    <select class="form-control" id="location" name="location">
                                        <option value="0" selected disabled>{{ trans('panel.SelectStore') }}
                                        </option>
                                        @foreach($locations as $location)

                                            <option value="{{$location->id}}">{{$location->name_ar}} </option>

                                        @endforeach

                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="amount">{{ trans('panel.amount') }} </label>
                                    <input type="text" class="form-control" name="amount"
                                           value="{{ old('amount') }}" id="amount" aria-describedby="nameHelp"
                                           placeholder="{{ trans('panel.amount') }} ">
                                </div>
                            </div>

                        </div>

                        <div class="row hidden priceRow">
                            <div class="col">
                                <div class="form-group">
                                    <label for="price">{{ trans('panel.PriceBuy') }} </label>
                                    <input type="text" class="form-control" name="price"
                                           value="{{ old('price') }}" id="price" aria-describedby="nameHelp"
                                           placeholder="{{ trans('panel.PriceBuy') }} ">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class='modal-footer'>
                        <button type="button" id='add_transaction_btn'
                                class="btn btn-success waves-effect waves-classic">{{ trans('panel.Add') }}
                        </button>
                        <button type="button" class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">
                            {{ trans('panel.cancel') }}
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <div class="page-tabs">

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
                                {{--                                <th scope="col"></th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.OrdersNumber') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.customerName') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('OperationType') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.amount') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.PriceBuy') }}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                       {{ trans('panel.MovementCancel') }}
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.all.min.js"></script>
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            /*$('select').select2({
                placeholder: 'Select an option'
            });*/
            let url = '{{ env('SYSTEM_URL') }}'
            $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable

                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("stors/items/transaction")}}',
                    type: 'GET',
                    data: function (d) {
                        d.item_id = '{{Route::input("item_id")}}';
                            d.location_id = '{{Route::input("location_id")}}';


                    }

                },
                columns: [
                    {data: 'order_id', name: 'order_id'},
                    {data: 'customer_name', name: 'customer_name'},
                    {data: 'transaction_type', name: 'transaction_type'},
                    {data: 'amount', name: 'amount'},
                    {data: 'price', name: 'price'},
                    {data: 'id', name: 'id'},



                ],
                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if(row.order_id != 0){
                                return '<a href="'+url+'orders/items/'+row.order_id+'">'+row.order_id+'</a>'
                            }else{
                               return  row.order_id;
                            }
                        },

                    },
                    {
                        "targets": 1,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if(row.orders != null){
                                if(row.orders.customer_data != null){
                                    return row.orders.customer_data.first_name+' '+row.orders.customer_data.last_name;
                                }else{
                                    return '{{ trans('panel.notFount') }}' ;
                                }
                            }else{
                               return '{{ trans('panel.notFount') }}' ;
                            }
                        },

                    },
                    {
                        "targets": 2,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {

                            return  row.transactions.name_ar
                        },



                    }, {
                        "targets": 3,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {

                           return  "<div class='lable-me clicks' data-title= '" +
                            "{{ trans('panel.EditOpenQuantity') }}" +
                            "'  data-field='amount'data-item_id='" +
                            row.id +
                            "'>" +

                            " <lable>" +
                          data +
                            "</lable>" +

                            "</div>" ;
                        },



                    },

                    {
                        "targets": 4,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                           if(row.transaction_type_id == 3||row.transaction_type_id == 4){
                               return  "<div class='lable-me clicks' data-title= '" +
                                   "{{ trans('panel.EditPriceOpenQuantity') }}" +
                                   "'  data-field='price'data-item_id='" +
                                   row.id +
                                   "'>" +

                                   " <lable>" +
                                   data +
                                   "</lable>" +

                                   "</div>" ;
                           }else{
                               return  '--'
                           }

                        },
                    },

                    {
                        "targets": 5,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if(row.transaction_type_id == 4 ){
                                  return  '--'
                            }else{
                                return   '<a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                    '{{trans("file.Delete")}}' +
                                    '" data-id="' +
                                    row.id +
                                    '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                    '<i class="fa fa-trash fa-fw"></i>' +
                                    ' </a>' ;
                            }

                            // return '';
                        },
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
            $('.dataTable').on('click', '.clicks', function (e) {
                var t = $(this);

                var title = $(this).data('title');
                var id = $(this).data('item_id');
                // var item_id = $(this).parent().parent().data('item_id');
                var field = $(this).data('field');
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

                        if (value && value.match(/^-?\d*(\.\d+)?$/)) {
                            $.ajax({
                                url: '{{ route('stors.transaction.liveUpdate') }}',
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
                                        // t.find('lable').text(data);
                                        window.location.reload()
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
            $('.deleteMovement').click(function () {

                var t = $(this);

                var title = '{{ trans('panel.ConfirmMessageDeleteMovement') }}';
                var id = '{{$item->id}}';
                var location_id = '{{Route::input("location_id")}}';
                // var item_id = $(this).parent().parent().data('item_id');
                swal({
                    title: title,
                    showCancelButton: false,
                    confirmButtonText: '{{trans("panel.save")}}',
                    showLoaderOnConfirm: true,
                    preConfirm: (value) => {

                        // if (value && value.match(/^-?\d*(\.\d+)?$/)) {

                            $.ajax({
                                url: '{{ route('stors.transaction.deleteAll') }}',
                                type: 'post',
                                data: {
                                    'id': id,
                                    'location_id': location_id,

                                },
                                success: function (data) {
                                    if (data == 0) {
                                        swal.showValidationMessage(
                                            '{{ trans('panel.InternalErrors') }}'
                                        );
                                        return false;
                                    } else {
                                        // t.find('lable').text(data);
                                        window.location.reload()
                                    }


                                }
                            });
                        {{--} else {--}}
                        {{--    swal.showValidationMessage(--}}
                        {{--        '{{ trans('panel.EnterValue') }}'--}}
                        {{--    );--}}
                        {{--    return false;--}}
                        {{--}--}}

                    },
                    allowOutsideClick: () => !swal.isLoading()
                }).then((result) => {

                });
            });


        });
    </script>

    <script>

        $(document).ready(function () {
            $('#add_transaction_btn').click(function () {
                var transaction_id = $('#transaction').val();
                var location_id_to = $('#location').val();
                var amount = $('#amount').val();
                var price = $('#price').val();
                var item_id = '{{Route::input("item_id")}}';
                var location_id = '{{Route::input("location_id")}}';
                $.ajax({
                    type: 'post',
                    url: '{{route('stors.transaction.add')}}',
                    data: {
                        'transaction_id': transaction_id,
                        'location_id_to': location_id_to,
                        'amount': amount,
                        'price': price,
                        'item_id': item_id,
                        'location_id': location_id,

                    },
                    success: function (data) {
                        if(data == 1){
                            location.reload();
                        }else {
                           $('.alert-warning').removeClass('hidden')
                        }

                        // console.log(data);
                    },
                    error: function (reject) {
                        if (reject.status === 422) {
                            var response = JSON.parse(reject.responseText);

                            var errorString = '  <div class="alert alert-danger  ">';
                            $.each(response.errors, function (key, value) {
                                errorString += '<p>' + value + '</p>';
                            });
                            errorString += ' </div>';
                            $('.errors').html(errorString);
                        }

                    }
                });

            });
            $('select[name=transaction]').change(function () {

                if ($(this).val() == 1) {
                    $('.location').removeClass('hidden');
                } else {
                    $('.location').addClass('hidden');
                }
                if ($(this).val() == 3) {
                    $('.priceRow').removeClass('hidden');
                } else {
                    $('.priceRow').addClass('hidden');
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
                    url: '{{route('stors.transaction.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                        location.reload();
                    }
                });
            });







        });

    </script>
@endsection
