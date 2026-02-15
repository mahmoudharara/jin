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
                        <div class="col-2" style="margin: auto">

                            <div class=" lable-me">
                                <h6>{{ trans('panel.StoreName') }} </h6>
                            </div>

                            <div class=" lable-me">
                                <h6>{{ trans('panel.ItemsCount') }} </h6>
                            </div>
                        </div>
                        <div class="col-3" style="margin: auto">

                            <div class="lable-color clr-t">
                                <h6>{{$location->name_ar}}</h6>
                            </div>

                            <div class="lable-color me-clr">
                                <h6>{{$countItem}}</h6>
                            </div>
                        </div>

                    </div>

                </div>


            </div>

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
                    <div class="row">
                        <div class="col-3  " style="margin-top: 5px ;margin-right: 5px">
                            {{--                            <label for="lang">اوقات التوصيل </label>--}}
                            <div class="form-group">
                                <select name="storeItem" id="storeItem" class="form-control">
                                    <option value="0">{{ trans('panel.all') }}</option>
                                    {{--                                    @foreach($workingTime as $time)--}}
                                    {{--                                        <option--}}
                                    {{--                                            value="{{$time->id}}">{{$time['time_from'] . ' - ' . $time['time_to']}}</option>--}}
                                    {{--                                    @endforeach--}}
                                    <option value="1">{{ trans('panel.ItemsInStore') }}</option>
                                    <option value="2">{{ trans('panel.ItemsLimited') }}</option>
                                    <option value="3">{{ trans('panel.ItemsPriceZero') }}</option>

                                </select>
                            </div>
                        </div>
                        <div class="col-3  " style="margin-top: 5px ;margin-right: 5px">
                            <div class="form-group">
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="0">{{ trans('panel.all') }}</option>
                                    @foreach($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-3  hidden" style="margin-top: 5px ;margin-right: 5px">
                            <div class="form-group">
                                <button id="ExportPDF" type="button" class="btn btn-success">{{ trans('panel.ExportPDF') }}</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable" cellspacing="10">
                            <thead>
                            <tr>
                                {{--                                <th scope="col"></th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.price')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.priceAfterDiscount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.limitOfBuy')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.category') }}

                                    </div>
                                </th>
                                {{--                                <th scope="col">--}}
                                {{--                                    <div class="table-header">--}}
                                {{--                                        اللغة--}}

                                {{--                                    </div>--}}
                                {{--                                </th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.remindAmount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.Added') }}
                                    </div>
                                </th>
                                {{--                                <th scope="col">--}}
                                {{--                                    <div class="table-header">--}}
                                {{--                                        ترتيب الظهور--}}
                                {{--                                    </div>--}}
                                {{--                                </th>--}}
                                {{--                                <th scope="col" class="text-center"><i class="text-warning fas fa-exchange-alt"></i></th>--}}
                                {{--                                <th scope="col" class="text-center">--}}
                                {{--                                    <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>--}}
                                {{--                                </th>--}}
                                {{--                                <th scope="col" class="text-danger text-center">--}}
                                {{--                                    <i class="fa fa-trash fa-fw"></i>--}}
                                {{--                                </th>--}}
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


            if ($('#storeItem').val() == 2) {
                $('#ExportPDF').parent().parent().removeClass('hidden');
            } else {
                $('#ExportPDF').parent().parent().addClass('hidden');
            }


            /*$('select').select2({
                placeholder: 'Select an option'
            });*/

            var table = $('.dataTable').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                "pageLength": 50,
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("stors/items3")}}',
                    type: 'GET',
                    data: function (d) {
                        d.storeItem = $('#storeItem').val();
                        d.location_id = '{{Route::input('location_id')}}';
                        d.category_id = $('#category_id').val();

                    }

                },
                columns: [
                    // {data: 'id', name: 'id'},
                    {data: 'name_ar', name: 'name_ar'},
                    {data: 'price', name: 'price'},
                    {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'discount_price', name: 'discount_price'},
                    {data: 'category', name: 'category'},
                    // {data: 'lang', name: 'lang'},
                    {data: 'quantity', name: 'quantity'},
                    {data: 'active', name: 'active'},
                    {data: 'StoreItemTransactions', name: 'StoreItemTransactions'},
                    // {data: 'edit', name: 'edit'},
                    // {data: 'id', name: 'id'},
                    // {data: 'id', name: 'id'},
                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {
                            var name = '';
                            if (row.name == undefined) {
                                name = row.name_ar;
                            }else{
                                name = row.name;
                            }

                            return "<div class='media align-items-center'>" +
                                " <figure>" +
                                " <img src='" +
                                '{{ env('Upload_URL')}}' + '/' + row.image +
                                "'" +
                                "    alt=''>" +
                                "  </figure>" +
                                " <div class='media-body'>" +
                                " <h5 class='mt-0'>" +
                                name +
                                "</h5>" +
                                "  </div>" +
                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    {
                        "targets": 1,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class=' ' data-title= '" +
                                "{{ trans('panel.priceUpdate') }}" +
                                "'  data-field='price' data-item_id='" +
                                row.id +
                                "'>" +
                                " <span>TL</span>" +
                                " <lable>" +
                                row.price +
                                "</lable>" +

                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    {
                        "targets": 2,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class='' data-title= '" +
                                "{{ trans('panel.DiscountPriceUpdate')}}" +
                                "'  data-field='discount_price'data-item_id='" +
                                row.id +
                                "'>" +
                                " <span>TL</span>" +
                                " <lable>" +
                                row.discount_price +
                                "</lable>" +

                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    {
                        "targets": 3,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class=' ' data-title= '" +
                                "{{ trans('panel.updateLimitOfBuy') }}" +
                                "'  data-field='highest_quantity'data-item_id='" +
                                row.id +
                                "'>" +
                                " <lable>" +
                                row.highest_quantity +
                                "</lable>" +

                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },


                    {
                        "targets": 4,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if (row.category) {
                                return row.category.name_ar;
                            } else {
                                return '';
                            }


                            {{--return "<div class='form-group lable-me lable-fet'> " +--}}
                            {{--"<select class='form-control' name='feature_id'>" +--}}

                            {{--@foreach($features as $feature)--}}
                            {{--    "<option " +--}}
                            {{--"  " +--}}
                            {{--"value='" +--}}
                            {{--{{$feature->id}}  +--}}
                            {{--" '>" +--}}
                            {{--'{{$feature->name_ar}}' +--}}
                            {{--" </option> " +--}}
                            {{--@endforeach +--}}
                            {{--    "</select>" +--}}

                            {{--"</div>" +--}}
                            {{--"" +--}}
                            {{--"" +--}}
                            {{--"";--}}
                        },
                    },
                        {{--{--}}
                        {{--    "targets": 5,--}}
                        {{--    "orderable": false,--}}
                        {{--    "className": "text-center",--}}
                        {{--    "width": "200px",--}}
                        {{--    "render": function (data, type, row) {--}}
                        {{--        if(row.category_id == 1 || row.category_id == 2){--}}
                        {{--            if(row.lang == 0){--}}
                        {{--                return 'الكل'--}}
                        {{--            }else if(row.lang == 1){--}}
                        {{--                return 'عربي'--}}
                        {{--            }else{--}}
                        {{--                return 'تركي'--}}
                        {{--            }--}}
                        {{--        }else{--}}
                        {{--            return '<div class="form-group lable-me lable-fet"  >' +--}}
                        {{--                '<select class="form-control" name="lang_id" data-item_id="' +--}}
                        {{--                row.id +--}}
                        {{--                '">' +--}}
                        {{--                '<option value="0" ' +--}}
                        {{--                (row.lang == 0 ? 'selected' : '') +--}}
                        {{--                '> الكل</option>' +--}}
                        {{--                '<option value="1"' +--}}
                        {{--                (row.lang == 1 ? 'selected' : '') +--}}
                        {{--                ' > عربي</option>' +--}}
                        {{--                '<option value="2"' +--}}
                        {{--                (row.lang == 2 ? 'selected' : '') +--}}
                        {{--                ' > تركي</option>' +--}}
                        {{--                '' +--}}
                        {{--                '</select>' +--}}
                        {{--                '</div>' +--}}
                        {{--                '';--}}

                        {{--        }--}}


                        {{--        --}}{{--return "<div class='form-group lable-me lable-fet'> " +--}}
                        {{--        --}}{{--"<select class='form-control' name='feature_id'>" +--}}

                        {{--        --}}{{--@foreach($features as $feature)--}}
                        {{--        --}}{{--    "<option " +--}}
                        {{--        --}}{{--"  " +--}}
                        {{--        --}}{{--"value='" +--}}
                        {{--        --}}{{--{{$feature->id}}  +--}}
                        {{--        --}}{{--" '>" +--}}
                        {{--        --}}{{--'{{$feature->name_ar}}' +--}}
                        {{--        --}}{{--" </option> " +--}}
                        {{--        --}}{{--@endforeach +--}}
                        {{--        --}}{{--    "</select>" +--}}

                        {{--        --}}{{--"</div>" +--}}
                        {{--        --}}{{--"" +--}}
                        {{--        --}}{{--"" +--}}
                        {{--        --}}{{--"";--}}
                        {{--    },--}}
                        {{--},--}}
                    {
                        "targets": 5,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class=' ' data-title= '" +
                                "{{ trans('panel.UpdateAmount') }}" +
                                "'  data-field='quantity'data-item_id='" +
                                row.id +
                                "'>" +
                                " <lable>" +
                                row.quantity +
                                "</lable>" +

                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },


                    {
                        "targets": 6,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "<span class='text-center res_status text-primary '>" +
                                    '{{ trans('panel.isActive') }}' +
                                    "</span>" +

                                    "";
                            } else {
                                return "<span class='text-center res_status text-danger '>" +
                                    '{{ trans('panel.isUnActive') }}' +
                                    "</span>" +

                                    "";

                            }
                        },
                    },
                    {
                        "targets": 7,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {

                            if (row.store_item_transactions_count > 0) {
                                return " <a target='_blank' href='" +
                                    '{{ url('stors/items/transaction/'.Route::input('location_id'))}}' + '/' + row.id +
                                    "' class='text-warning'>" +
                                    "<i class='fas fa-exchange-alt'></i></a>" +

                                    ""
                            } else {
                                return '<div class="addToStore" >' +
                                    '<a href="#" class="btn btn-warning clicks"  data-location="' +
                                        {{Route::input('location_id')}} +
                                            '"  data-item="' +
                                    row.id +
                                    '" >' +
                                    "<span class='text-center res_status  ' style='color: #fff'> " +
                                    '{{ trans('panel.AddInStore') }} ' +
                                    "</span>" +
                                    '' +
                                    '  </a>' +
                                    '</span>';
                            }
                        },
                    },

                    // {
                    //     "targets": 8,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "className": "text-center",
                    //     "render": function (data, type, row) {
                    //
                    //     },
                    // },

                    {{--{--}}
                    {{--    "targets": 8,--}}
                    {{--    "orderable": false,--}}
                    {{--    "className": "text-center",--}}
                    {{--    "width": "200px",--}}
                    {{--    "render": function (data, type, row) {--}}
                    {{--        var image;--}}

                    {{--        if (row.active == 1) {--}}
                    {{--            image = '{{asset('new_assets/images/stop-fill.png')}}';--}}
                    {{--        } else {--}}
                    {{--            image = '{{asset('new_assets/images/stop.png')}}';--}}
                    {{--        }--}}
                    {{--        // return 'dss';--}}
                    {{--        return   '<a href="javascript:;" class="status_msg active-confirm" data-message="' +--}}
                    {{--            row.active +--}}
                    {{--            '" data-id="' +--}}
                    {{--            row.id +--}}
                    {{--            '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +--}}
                    {{--            '<img src="' +--}}
                    {{--            image +--}}
                    {{--            '" alt="Stop" width="16" />' +--}}
                    {{--            ' </a>'--}}
                    {{--        // return " <a href='javascript:;'  data-message='" +--}}
                    {{--        //     row.active +--}}
                    {{--        //     "'  data-id='" +--}}
                    {{--        //     row.id +--}}
                    {{--        //     "' data-placement='top'  data-toggle='tooltip'  title='تفعيل والغاء '" +--}}
                    {{--        //     '<img src="' +--}}
                    {{--        //     image +--}}
                    {{--        //     '" alt="Stop" width="16" />' +--}}
                    {{--        //     "</a>" +--}}
                    {{--        //--}}
                    {{--        //     ""--}}
                    {{--    },--}}
                    {{--}, --}}

                    {{--{--}}
                    {{--    "targets": 9,--}}
                    {{--    "orderable": false,--}}
                    {{--    "width": "200px",--}}
                    {{--    "className": "text-center",--}}
                    {{--    "render": function (data, type, row) {--}}
                    {{--        return   '<a href="javascript:;" class="text-danger delete-confirm" data-message="' +--}}
                    {{--            '{{trans("file.Delete")}}' +--}}
                    {{--            '" data-id="' +--}}
                    {{--            row.id +--}}
                    {{--            '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +--}}
                    {{--            '<i class="fa fa-trash fa-fw"></i>' +--}}
                    {{--            ' </a>'--}}
                    {{--        // return '';--}}
                    {{--    },--}}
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

            $('#storeItem').on('change', function () {
                if ($(this).val() == 2) {
                    $('#ExportPDF').parent().parent().removeClass('hidden');
                } else {
                    $('#ExportPDF').parent().parent().addClass('hidden');
                }
                table.ajax.reload(null, false);
            });

            $('#category_id').on('change', function () {
                table.ajax.reload(null, false);
            });


            $('#ExportPDF').click(function () {

                let store = $('#storeItem').val();
                let location = '{{Route::input('location_id')}}';
                let category = $('#category_id').val();

                let url = '{{ env("SYSTEM_URL") }}';
                window.location.href = url + 'stors/export/pdf/' + location + '/' + category;
            });


            $('.dataTable').on('click', '.clicks', function (e) {
                var t = $(this);
                var location_id = $(this).data('location');
                var title = "{{ trans('panel.EnterOpenPrice') }} ";
                var item_id = $(this).data('item');

                swal({
                    title: title,
                    html:
                        '<input id="swal-input1" class="swal2-input" placeholder="{{ trans('panel.EnterQuantity') }}">' +
                        '<input id="swal-input2" class="swal2-input" placeholder="{{ trans('panel.EnterPriceBuy') }}" >',

                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: false,
                    confirmButtonText: '{{trans("panel.save")}}',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        var amount = document.getElementById('swal-input1').value;
                        var price = document.getElementById('swal-input2').value;
                        if (amount && amount.match(/^-?\d*(\.\d+)?$/) && price && price.match(/^-?\d*(\.\d+)?$/)) {
                            $.ajax({
                                url: '{{ route('stors.transaction.add') }}',
                                type: 'post',
                                data: {
                                    'item_id': item_id,
                                    'amount': amount,
                                    'price': price,
                                    'location_id': location_id,
                                    'transaction_id': 4,
                                },
                                success: function (data) {
                                    if (data == -1) {
                                        swal.showValidationMessage(
                                            '{{ trans('panel.InternalErrors') }}'
                                        );
                                        return false;
                                    } else {
                                        {{--                                        window.location.href = '{{url('stors/items/transaction') }}' + '/' + location_id + '/' + item_id;--}}
                                        window.open('{{url('stors/items/transaction') }}' + '/' + location_id + '/' + item_id, '_blank');
                                        // console.log(t.parents('addToStore').html());
                                        t.parents('.addToStore').html(" <a target='_blank' href='" +
                                            '{{ url('stors/items/transaction/'.Route::input('location_id'))}}' + '/' + item_id +
                                            "' class='text-warning'>" +
                                            "<i class='fas fa-exchange-alt'></i></a>")
                                        // target = "_blank"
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
            $('.allItems').on('click', '.clicks', function (e) {
                var t = $(this);
                var field = $(this).data('field');

                var title = $(this).data('title');
                var item_id = $(this).data('item_id');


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
                                url: '{{ route('items.liveUpdate') }}',
                                type: 'post',
                                data: {
                                    'item_id': item_id,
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
                    url: '{{route('items.delete')}}',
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

                var id = $(t).data('id');
                var status = $(t).data('message');

                $.ajax({
                    type: 'post',
                    url: '{{route('items.activation')}}',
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
                        } else if (data == 1) {
                            $(t).parent().parent().find('.res_status').removeClass('text-danger').addClass('text-primary').text('مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop-fill.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                        }
                    }
                });
            });

            var th;
            $(".table55").on("click", ".delete-from-offer", function (e) {
                e.preventDefault();
                th = $(this);
                var message = $(this).data('message');
                $('#offerDeleteModal .modal-header h3').html(message);
                $('#offerDeleteModal .modal-body p').html("هل انت متاكد من ازالة الصنف من العروض ..؟");
                $('#offerDeleteModal').modal('show');
            });

            $('#btnYesDeleteOffer').click(function () {
                var id = $(th).data('id');


                $.ajax({
                    type: 'post',
                    url: '{{route('items.deleteFromOffer')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        // alert(data);
                        $(th).parent().parent().fadeOut('1000');
                        $('#offerDeleteModal').modal('hide');
                    }
                });
            });

        });

    </script>
@endsection
