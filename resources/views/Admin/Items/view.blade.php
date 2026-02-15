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
    </style>
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.itemManagement')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav clearfix d-block">
                <div class="btn-top mr-auto float-left">

                    <a href="{{route('brands.view')}}" class="btn btn-primary">{{trans('panel.BrandsManagement')}} </a>

{{--                    @if (Auth::user()->can('department_of_departments'))--}}
{{--                        <a class="btn btn-primary" href="{{ route('category.view') }}">--}}
{{--                            {{trans('panel.categoryManagement')}}--}}
{{--                        </a>--}}

{{--                    @endif--}}

                    @if (Auth::user()->can('items_add_edit'))
                        <a href="{{route('items.add')}}" class="btn btn-primary">{{trans('panel.addItem')}} </a>
                    @endif


                    <a href="{{route('features.view')}}"
                       class="btn btn-primary">{{trans('panel.featureManagement')}}</a>
{{--                    <a href="{{route('units.view')}}" class="btn btn-primary">{{trans('panel.unitManagement')}}</a>--}}

{{--                    <a href="{{route('not.active.items.view')}}"--}}
{{--                       class="btn btn-primary">{{trans('panel.NotActiveitem')}}</a>--}}

                </div>
                <div class="nav nav-tabs ml-auto float-right" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link z-index-4 active " id="nav-all-tab" data-toggle="tab" href="#nav-all"
                       role="tab" aria-controls="nav-all" aria-selected="true">{{trans('panel.AllItem')}}</a>

                    <a class="nav-item nav-link z-index-3  " id="nav-home-tab" data-toggle="tab" href="#nav-home"
                       role="tab" aria-controls="nav-home" aria-selected="false">{{trans('panel.vegetables')}}</a>
                    <a class="nav-item nav-link z-index-2" id="nav-profile-tab" data-toggle="tab" href="#nav-profile"
                       role="tab" aria-controls="nav-profile" aria-selected="false">{{trans('panel.fruits')}}</a>
                    {{--<a class="nav-item nav-link z-index-1" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">العروض</a>--}}
                    <a class="nav-item nav-link z-index-1" id="nav-market-tab" data-toggle="tab" href="#nav-market"
                       role="tab" aria-controls="nav-market" aria-selected="false">{{trans('panel.Market')}}</a>
{{--                    <a class="nav-item nav-link z-index-0" id="nav-offer-tab" data-toggle="tab" href="#nav-offer"--}}
{{--                       role="tab" aria-controls="nav-market" aria-selected="false">{{trans('panel.offers')}}</a>--}}
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                @if(\Session::has('success'))
                    <div class='alert alert-success'>
                        <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                        {{ Session::get('success')}}
                    </div>
                @endif
                <div class="error_msg">

                </div>


                <div class="tab-pane fade  show active" id="nav-all" role="tabpanel" aria-labelledby="nav-all-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped      allItems" cellspacing="10" style="width: 100%">
                            <thead>
                            <tr>
                                {{--                                <th scope="col"></th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}
                                    </div>
                                </th>
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.price')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.priceAfterDiscount')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
                                <th scope="col">
                                    <div class="table-header">
{{--                                        {{trans('panel.limitOfBuy')}}--}}
                                        {{trans('panel.Barcode')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">

                                        {{trans('panel.category')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">

                                        {{trans('panel.language')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">

                                        {{trans('panel.LimitOfBuy')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        ترتيب الظهور--}}
{{--                                    </div>--}}
{{--                                </th>--}}
                                @if (Auth::user()->can('items_add_edit'))
                                    <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>
                                    <th scope="col" class="text-center">
                                        <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>
                                    </th>
                                @endif
                                @if (Auth::user()->can('items_add_delete'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif

                            </tr>
                            </thead>

                        </table>
                    </div>
                </div>
                <div class="tab-pane fade  " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable2 table1" cellspacing="10" style="width: 100%">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}
                                    </div>
                                </th>
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.price')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.priceAfterDiscount')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.limitOfBuy')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{--                                        {{trans('panel.limitOfBuy')}}--}}
                                        {{trans('panel.Barcode')}}
                                    </div>
                                </th>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.feature')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
{{--                                        {{trans('panel.remindAmount')}}--}}
                                        {{trans('panel.LimitOfBuy')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>
                                {{--<th scope="col">
                                    <div class="table-header">
                                        ترتيب الظهور
                                    </div>
                                </th>--}}
                                @if (Auth::user()->can('items_add_edit'))
                                    <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>
                                    <th scope="col" class="text-center">
                                        <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>
                                    </th>
                                @endif
                                @if (Auth::user()->can('items_add_delete'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif

                            </tr>
                            </thead>

                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable3 table2" cellspacing="10" style="width: 100%">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}
                                    </div>
                                </th>
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.price')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.priceAfterDiscount')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        {{trans('panel.limitOfBuy')}}--}}
{{--                                    </div>--}}
{{--                                </th>--}}

                                <th scope="col">
                                    <div class="table-header">
                                        {{--                                        {{trans('panel.limitOfBuy')}}--}}
                                        {{trans('panel.Barcode')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.feature')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
{{--                                        {{trans('panel.remindAmount')}}--}}
                                        {{trans('panel.LimitOfBuy')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>
                                {{-- <th scope="col">
                                     <div class="table-header">
                                         ترتيب الظهور
                                     </div>
                                 </th>--}}
                                @if (Auth::user()->can('items_add_edit'))

                                    <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>
                                    <th scope="col" class="text-center">
                                        <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>
                                    </th>
                                @endif

                                @if (Auth::user()->can('items_add_delete'))
                                    <th scope="col" class="text-danger text-center">
                                        <i class="fa fa-trash fa-fw"></i>
                                    </th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>


                            </tbody>
                        </table>
                    </div>
                </div>
                {{--<div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable table3" cellspacing="10">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        إسم الصنف
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        السعر
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        السعر بعد الخصم
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        الحد الأقصى للشراء
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        الميزة
                                    </div>
                                </th>
                                --}}{{--<th scope="col">
                                    <div class="table-header">
                                        الكمية المتبقية
                                    </div>
                                </th>--}}{{--
                                <th scope="col">
                                    <div class="table-header">
                                        التفعيل
                                    </div>
                                </th>
                                --}}{{--<th scope="col">
                                    <div class="table-header">
                                        ترتيب الظهور
                                    </div>
                                </th>--}}{{--
                                <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>
                                <th scope="col" class="text-center">
                                    <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />
                                </th>
                                <th scope="col" class="text-danger text-center">
                                    <i class="fa fa-trash fa-fw"></i>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($category3 as $item)
                                <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                    <th scope="row">
                                        <input type="checkbox" name="items_box[]" id="items_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                    <td>
                                        <div class="media align-items-center">
                                            <figure>
                                                <img src="{{ env('Upload_URL').$item->image }}" alt="{{ $item->name_ar }}">
                                            </figure>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="lable-me clicks" data-title="تعديل السعر" data-field="price">
                                            <span>TL</span> <lable>{{ $item->price }}</lable>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="lable-me clicks" data-title="تعديل السعر بعد الخصم" data-field="discount_price">
                                            <span>TL</span> <lable>{{ $item->discount_price }}</lable>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="lable-me clicks" data-title="تعديل الحد الأقصى للشراء" data-field="highest_quantity">
                                            <lable>{{ $item->highest_quantity }}</lable>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="hidden">{{ $item->features_data->name_ar }}</span>
                                        <div class="form-group lable-me lable-fet">
                                            <select class="form-control" name="feature_id">
                                                @foreach($features as $feature)
                                                    <option {{ $item->feature_id == $feature->id ? 'selected' : '' }} value="{{ $feature->id }}">{{ $feature->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>
                                    --}}{{--<td>
                                        <div class="lable-me clicks" data-title="تعديل الكمية المتبقية" data-field="quantity">
                                            <lable>{{ $item->quantity }}</lable>
                                        </div>
                                    </td>--}}{{--
                                    <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                        {{ $item->active == 1 ? 'مفعل' : 'غير مفعل' }}
                                    </td>
                                    --}}{{--<td class="text-center">1</td>--}}{{--
                                    <td class="text-center">
                                        <a href="{{route('items.edit',$item->id)}}" class="text-warning"><i class="fa fa-edit fa-fw"></i></a>

                                    </td>

                                    <td class="text-center">
                                        <a href="javascript:;" class="status_msg active-confirm" data-message="{{$item->active}}" data-id="{{$item->id}}">
                                            <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />
                                        </a>
                                    </td>

                                    <td class="text-center">
                                        <a href="javascript:;" class="text-danger delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i class="fa fa-trash fa-fw"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div--}}
                <div class="tab-pane fade" id="nav-market" role="tabpanel" aria-labelledby="nav-market-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable table4" cellspacing="10">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.nameOfCatagoryAr')}}

                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.nameOfCatagoryTr')}}

                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.language')}}

                                    </div>
                                </th>
                                <th scope="col" class="text-center"><i class="text-warning fa fa-eye fa-fw"></i></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($category as $item)
                                <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                    <th scope="row">
                                        <input type="checkbox" name="items_box[]" id="items_box" class="checkboxes"
                                               value="{{ $item->id }}" title="ch"/>
                                    <td>
                                        <div class="media align-items-center">
                                            <figure>
                                                <img src="{{ env('Upload_URL').$item->image_ar }}"
                                                     alt="{{ $item->name_ar }}">
                                            </figure>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $item->name_ar }}</h5>

                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="media align-items-center">
                                            <figure>
                                                <img src="{{ env('Upload_URL').$item->image_tr }}"
                                                     alt="{{ $item->name_tr }}">
                                            </figure>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $item->name_tr }}</h5>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        @if($item->lang == 1)
                                            {{trans('panel.arabic')}}

                                        @elseif($item->lang == 2)
                                            {{trans('panel.turkish')}}


                                        @else
                                            {{trans('panel.all')}}

                                        @endif


                                    </td>

                                    <td class="text-center">
                                        <a href="{{route('items.market',$item->id)}}?s_type=2" class="text-warning"><i
                                                class="fa fa-eye fa-fw"></i></a>

                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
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



            $('.dataTable').DataTable({
                "pageLength": 100,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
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




            let DT1 = $('.allItems').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                "dom": '<"toolbar">fltip',
                "pageLength": 50,
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{url("orders/getAll/1")}}?s_type=2',
                    type: 'GET',
                    data: function ( d ) {
                        d.s_type = $('#tbl_select').val();
                    }

                },
                columns: [
                    // {data: 'id', name: 'id'},
                        @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                    {data: 'name_ar', name: 'name_ar'},
                        @else
                    {data: 'name_tr', name: 'name_tr'},
                    @endif
                    // {data: 'price', name: 'price'},
                    // {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'barcode', name: 'barcode'},
                    // {data: 'discount_price', name: 'discount_price'},
                    {data: 'category', name: 'category'},
                    {data: 'lang', name: 'lang'},
                    {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'active', name: 'active'},
                    @if (Auth::user()->can('items_add_edit'))
                    {data: 'edit', name: 'edit'},
                    {data: 'id', name: 'id'},
                    @endif
                        @if (Auth::user()->can('items_add_delete'))
                    {data: 'id', name: 'id'},
                @endif

                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {


                            return "<div class='media align-items-center'>" +
                                " <figure>" +
                                " <img src='" +
                                '{{ env('Upload_URL')}}' + '/' + row.image +
                                "'" +
                                "    alt=''>" +
                                "  </figure>" +
                                " <div class='media-body'>" +
                                " <h5 class='mt-0'>" +
                                row.name_ar +
                                "</h5>" +

                                " <h5 class='mt-0'>" +
                                '[' + row.unit_name_ar + ']'+
                                "</h5>" +
                                "  </div>" +
                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    // {
                    //     "targets": 1,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل السعر" +
                    //             "'  data-field='price' data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 2,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل سعر الخصم " +
                    //             "'  data-field='discount_price'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.discount_price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 3,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل الحد الاقصى للشراء " +
                    //             "'  data-field='highest_quantity'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <lable>" +
                    //             row.highest_quantity +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    {
                        "targets": 1,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {
                                    if( row.barcode == null){
                                        row.barcode ='';
                                    }
                            return "<div class='lable-me clicks' data-title= '" +
                                "       {{trans('panel.UpdateBarcode')}} " +
                                "'  data-field='barcode'data-item_id='" +
                                row.id +
                                "'>" +
                                " <lable>" +
                                row.barcode +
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
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                        if(row.category){
                            @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                return row.category.name_ar;
                            @else
                                return row.category.name_tr;
                            @endif

                        }else{
                            return'';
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
                    {
                        "targets": 3,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if(row.category_id == 1 || row.category_id == 2){
                                if(row.lang == 0){
                                   return '{{trans("panel.all")}}'
                                }else if(row.lang == 1){
                                    return ' {{trans("panel.p_language")}}'
                                }else{
                                    return ' {{trans("panel.s_language")}}'
                                }
                            }else{
                                return '<div class="form-group lable-me lable-fet"  >' +
                                    '<select class="form-control" name="lang_id" data-item_id="' +
                                    row.id +
                                    '">' +
                                    '<option value="0" ' +
                                    (row.lang == 0 ? 'selected' : '') +
                                    '> {{trans("panel.all")}}</option>' +
                                    '<option value="1"' +
                                    (row.lang == 1 ? 'selected' : '') +
                                    ' >  {{trans("panel.p_language")}}</option>' +
                                    '<option value="2"' +
                                    (row.lang == 2 ? 'selected' : '') +
                                    ' > {{trans("panel.s_language")}}</option>' +
                                    '' +
                                    '</select>' +
                                    '</div>' +
                                    '';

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
                    {
                        "targets": 4,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class='lable-me clicks' data-title= '" +
                                    '{{trans("panel.UpdateAmount")}}' +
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
                        "targets": 5,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "<span class='text-center res_status text-primary '>" +
                                    ' {{trans("panel.isActive")}}' +
                                    "</span>" +

                                    "";
                            } else {
                                return "<span class='text-center res_status text-danger '>" +
                                    ' {{trans("panel.isUnActive")}}'+
                                    "</span>" +

                                    "";

                            }
                        },
                    },
                        @if (Auth::user()->can('items_add_edit'))
                    {
                        "targets": 6,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return " <a href='" +
                                '{{ url('items/edit')}}' + '/' + row.id +
                                "' class='text-warning'>" +
                                "<i class='fa fa-edit fa-fw'></i></a>" +

                                ""
                        },
                    },

                    {
                        "targets": 7,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            var image;

                            if (row.active == 1) {
                                image = '{{asset('new_assets/images/stop-fill.png')}}';
                            } else {
                                image = '{{asset('new_assets/images/stop.png')}}';
                            }
                            // return 'dss';
                            return   '<a href="javascript:;" class="status_msg active-confirm" data-message="' +
                                row.active +
                                '" data-id="' +
                                row.id +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<img src="' +
                                image +
                                '" alt="Stop" width="16" />' +
                                ' </a>'
                            // return " <a href='javascript:;'  data-message='" +
                            //     row.active +
                            //     "'  data-id='" +
                            //     row.id +
                            //     "' data-placement='top'  data-toggle='tooltip'  title='تفعيل والغاء '" +
                            //     '<img src="' +
                            //     image +
                            //     '" alt="Stop" width="16" />' +
                            //     "</a>" +
                            //
                            //     ""
                        },
                    },
                        @endif
                        @if (Auth::user()->can('items_add_delete'))
                        {
                            @if (Auth::user()->can('items_add_edit'))
                            "targets": 8,
                            @else
                            "targets": 6,
                            @endif
                            "orderable": false,
                            "width": "200px",
                            "className": "text-center",
                            "render": function (data, type, row) {
                                return   '<a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                    '{{trans("file.Delete")}}' +
                                    '" data-id="' +
                                    row.id +
                                    '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                    '<i class="fa fa-trash fa-fw"></i>' +
                                    ' </a>'
                                // return '';
                            },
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

            $('#DataTables_Table_1_filter input').unbind();
            $('#DataTables_Table_1_filter input').bind('keyup', function (e) {
                if (e.keyCode == 13) {
                    DT1.search(this.value).draw();
                }
            });

            $("div.toolbar").html("<select class='form-control mt-2 ml-4' id='tbl_select' name='tbl_select'>" +
                "<option value='1'>"+'{{ trans("panel.all") }}'+"</option>" +
                "<option selected value='2'>"+'{{ trans("panel.isActive") }}'+"</option>" +
                "<option value='3'>"+'{{ trans("panel.isUnActive") }}'+"</option>" +
                "</select>").css('float','left');

            $('#tbl_select').change(function () {
               let id = $(this).val();
                DT1.ajax.reload();

            });



            let DT2 = $('.dataTable2').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                "dom": '<"toolbar2">fltip',
                processing: true,
                serverSide: true,

                ajax: {

                    url: '{{ route('items.ajax.data',1) }}?s_type=2',
                    type: 'GET',
                    data: function ( d ) {
                        d.s_type = $('#tb2_select').val();
                    }

                },
                columns: [
                    // {data: 'id', name: 'id'},
                        @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                    {data: 'name_ar', name: 'name_ar'},
                        @else
                    {data: 'name_tr', name: 'name_tr'},
                    @endif
                    // {data: 'price', name: 'price'},
                    // {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'barcode', name: 'barcode'},
                    // {data: 'discount_price', name: 'discount_price'},
                    {data: 'category', name: 'category'},
                    {data: 'lang', name: 'lang'},
                    {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'active', name: 'active'},
                        @if (Auth::user()->can('items_add_edit'))
                    {data: 'edit', name: 'edit'},
                    {data: 'id', name: 'id'},
                        @endif
                        @if (Auth::user()->can('items_add_delete'))
                        {data: 'id', name: 'id'},
                        @endif

                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {


                            return "<div class='media align-items-center'>" +
                                " <figure>" +
                                " <img src='" +
                                '{{ env('Upload_URL')}}' + '/' + row.image +
                                "'" +
                                "    alt=''>" +
                                "  </figure>" +
                                " <div class='media-body'>" +
                                " <h5 class='mt-0'>" +
                                row.name_ar +
                                "</h5>" +

                                " <h5 class='mt-0'>" +
                                '[' + row.unit_name_ar + ']'+
                                "</h5>" +
                                "  </div>" +
                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    // {
                    //     "targets": 1,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل السعر" +
                    //             "'  data-field='price' data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 2,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل سعر الخصم " +
                    //             "'  data-field='discount_price'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.discount_price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 3,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل الحد الاقصى للشراء " +
                    //             "'  data-field='highest_quantity'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <lable>" +
                    //             row.highest_quantity +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    {
                        "targets": 1,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {
                            if( row.barcode == null){
                                row.barcode ='';
                            }
                            return "<div class='lable-me clicks' data-title= '" +
                                "       {{trans('panel.UpdateBarcode')}} " +
                                "'  data-field='barcode'data-item_id='" +
                                row.id +
                                "'>" +
                                " <lable>" +
                                row.barcode +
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
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if(row.category){
                                @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                    return row.category.name_ar;
                                @else
                                    return row.category.name_tr;
                                @endif
                            }else{
                                return'';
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
                    {
                        "targets": 3,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if(row.category_id == 1 || row.category_id == 2){
                                if(row.lang == 0){
                                    return '{{trans("panel.all")}}'
                                }else if(row.lang == 1){
                                    return ' {{trans("panel.p_language")}}'
                                }else{
                                    return ' {{trans("panel.s_language")}}'
                                }
                            }else{
                                return '<div class="form-group lable-me lable-fet"  >' +
                                    '<select class="form-control" name="lang_id" data-item_id="' +
                                    row.id +
                                    '">' +
                                    '<option value="0" ' +
                                    (row.lang == 0 ? 'selected' : '') +
                                    '> {{trans("panel.all")}}</option>' +
                                    '<option value="1"' +
                                    (row.lang == 1 ? 'selected' : '') +
                                    ' >  {{trans("panel.p_language")}}</option>' +
                                    '<option value="2"' +
                                    (row.lang == 2 ? 'selected' : '') +
                                    ' > {{trans("panel.s_language")}}</option>' +
                                    '' +
                                    '</select>' +
                                    '</div>' +
                                    '';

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
                    {
                        "targets": 4,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class='lable-me clicks' data-title= '" +
                                '{{trans("panel.UpdateAmount")}}' +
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
                        "targets": 5,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "<span class='text-center res_status text-primary '>" +
                                    ' {{trans("panel.isActive")}}' +
                                    "</span>" +

                                    "";
                            } else {
                                return "<span class='text-center res_status text-danger '>" +
                                    ' {{trans("panel.isUnActive")}}'+
                                    "</span>" +

                                    "";

                            }
                        },
                    },
                        @if (Auth::user()->can('items_add_edit'))
                    {
                        "targets": 6,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return " <a href='" +
                                '{{ url('items/edit')}}' + '/' + row.id +
                                "' class='text-warning'>" +
                                "<i class='fa fa-edit fa-fw'></i></a>" +

                                ""
                        },
                    },

                    {
                        "targets": 7,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            var image;

                            if (row.active == 1) {
                                image = '{{asset('new_assets/images/stop-fill.png')}}';
                            } else {
                                image = '{{asset('new_assets/images/stop.png')}}';
                            }
                            // return 'dss';
                            return   '<a href="javascript:;" class="status_msg active-confirm" data-message="' +
                                row.active +
                                '" data-id="' +
                                row.id +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<img src="' +
                                image +
                                '" alt="Stop" width="16" />' +
                                ' </a>'
                            // return " <a href='javascript:;'  data-message='" +
                            //     row.active +
                            //     "'  data-id='" +
                            //     row.id +
                            //     "' data-placement='top'  data-toggle='tooltip'  title='تفعيل والغاء '" +
                            //     '<img src="' +
                            //     image +
                            //     '" alt="Stop" width="16" />' +
                            //     "</a>" +
                            //
                            //     ""
                        },
                    },
                        @endif


                        @if (Auth::user()->can('items_add_delete'))
                    {
                        @if (Auth::user()->can('items_add_edit'))
                        "targets": 8,
                        @else
                        "targets": 6,
                        @endif
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return   '<a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                '{{trans("file.Delete")}}' +
                                '" data-id="' +
                                row.id +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<i class="fa fa-trash fa-fw"></i>' +
                                ' </a>'
                            // return '';
                        },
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


            $('#DataTables_Table_2_filter input').unbind();
            $('#DataTables_Table_2_filter input').bind('keyup', function (e) {
                if (e.keyCode == 13) {
                    DT2.search(this.value).draw();
                }
            });


            $("div.toolbar2").html("<select class='form-control mt-2 ml-4' id='tb2_select' name='tb2_select'>" +
                "<option value='1'>"+'{{ trans("panel.all") }}'+"</option>" +
                "<option selected value='2'>"+'{{ trans("panel.isActive") }}'+"</option>" +
                "<option value='3'>"+'{{ trans("panel.isUnActive") }}'+"</option>" +
                "</select>").css('float','left');

            $('#tb2_select').change(function () {
                let id = $(this).val();
                var tab = $(".nav-item.active").attr("href");

                DT2.ajax.reload();

                //window.location.href = '{{url("items/all")}}?tb_type='+id+'&tab='+tab;

            });

            let DT3 = $('.dataTable3').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                // "dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>", // horizobtal scrollable datatable
                "dom": '<"toolbar3">fltip',
                processing: true,
                serverSide: true,
                ajax: {

                    url: '{{ route('items.ajax.data',2) }}?s_type=2',
                    type: 'GET',
                    data: function ( d ) {
                        d.s_type = $('#tb3_select').val();
                    }

                },
                columns: [
                    // {data: 'id', name: 'id'},
                @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                    {data: 'name_ar', name: 'name_ar'},
            @else
                    {data: 'name_tr', name: 'name_tr'},
                @endif

                    // {data: 'price', name: 'price'},
                    // {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'barcode', name: 'barcode'},
                    // {data: 'discount_price', name: 'discount_price'},
                    {data: 'category', name: 'category'},
                    {data: 'lang', name: 'lang'},
                    {data: 'highest_quantity', name: 'highest_quantity'},
                    {data: 'active', name: 'active'},
                        @if (Auth::user()->can('items_add_edit'))
                    {data: 'edit', name: 'edit'},
                    {data: 'id', name: 'id'},
                        @endif

                        @if (Auth::user()->can('items_add_delete'))
                    {data: 'id', name: 'id'},
                    @endif
                    // {data: 'id', name: 'id'},

                ],

                "columnDefs": [
                    {
                        "targets": 0,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {


                            return "<div class='media align-items-center'>" +
                                " <figure>" +
                                " <img src='" +
                                '{{ env('Upload_URL')}}' + '/' + row.image +
                                "'" +
                                "    alt=''>" +
                                "  </figure>" +
                                " <div class='media-body'>" +
                                " <h5 class='mt-0'>" +
                                row.name_ar +
                                "</h5>" +

                                " <h5 class='mt-0'>" +
                                '[' + row.unit_name_ar + ']'+
                                "</h5>" +
                                "  </div>" +
                                "</div>" +
                                "" +
                                "" +
                                "";
                        },
                    },
                    // {
                    //     "targets": 1,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل السعر" +
                    //             "'  data-field='price' data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 2,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل سعر الخصم " +
                    //             "'  data-field='discount_price'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <span>TL</span>" +
                    //             " <lable>" +
                    //             row.discount_price +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    // {
                    //     "targets": 3,
                    //     "orderable": false,
                    //     "width": "200px",
                    //     "render": function (data, type, row) {
                    //
                    //         return "<div class='lable-me clicks' data-title= '" +
                    //             "تعديل الحد الاقصى للشراء " +
                    //             "'  data-field='highest_quantity'data-item_id='" +
                    //             row.id +
                    //             "'>" +
                    //             " <lable>" +
                    //             row.highest_quantity +
                    //             "</lable>" +
                    //
                    //             "</div>" +
                    //             "" +
                    //             "" +
                    //             "";
                    //     },
                    // },
                    {
                        "targets": 1,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {
                            if( row.barcode == null){
                                row.barcode ='';
                            }
                            return "<div class='lable-me clicks' data-title= '" +
                                "       {{trans('panel.UpdateBarcode')}} " +
                                "'  data-field='barcode'data-item_id='" +
                                row.id +
                                "'>" +
                                " <lable>" +
                                row.barcode +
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
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if(row.category){
                                @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                    return row.category.name_ar;
                                @else
                                    return row.category.name_tr;
                                @endif
                            }else{
                                return'';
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
                    {
                        "targets": 3,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            if(row.category_id == 1 || row.category_id == 2){
                                if(row.lang == 0){
                                    return '{{trans("panel.all")}}'
                                }else if(row.lang == 1){
                                    return ' {{trans("panel.p_language")}}'
                                }else{
                                    return ' {{trans("panel.s_language")}}'
                                }
                            }else{
                                return '<div class="form-group lable-me lable-fet"  >' +
                                    '<select class="form-control" name="lang_id" data-item_id="' +
                                    row.id +
                                    '">' +
                                    '<option value="0" ' +
                                    (row.lang == 0 ? 'selected' : '') +
                                    '> {{trans("panel.all")}}</option>' +
                                    '<option value="1"' +
                                    (row.lang == 1 ? 'selected' : '') +
                                    ' >  {{trans("panel.p_language")}}</option>' +
                                    '<option value="2"' +
                                    (row.lang == 2 ? 'selected' : '') +
                                    ' > {{trans("panel.s_language")}}</option>' +
                                    '' +
                                    '</select>' +
                                    '</div>' +
                                    '';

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
                    {
                        "targets": 4,
                        "orderable": false,
                        "width": "200px",
                        "render": function (data, type, row) {

                            return "<div class='lable-me clicks' data-title= '" +
                                '{{trans("panel.UpdateAmount")}}' +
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
                        "targets": 5,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            if (data == 1) {
                                return "<span class='text-center res_status text-primary '>" +
                                    ' {{trans("panel.isActive")}}' +
                                    "</span>" +

                                    "";
                            } else {
                                return "<span class='text-center res_status text-danger '>" +
                                    ' {{trans("panel.isUnActive")}}'+
                                    "</span>" +

                                    "";

                            }
                        },
                    },
                        @if (Auth::user()->can('items_add_edit'))
                    {
                        "targets": 6,
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return " <a href='" +
                                '{{ url('items/edit')}}' + '/' + row.id +
                                "' class='text-warning'>" +
                                "<i class='fa fa-edit fa-fw'></i></a>" +

                                ""
                        },
                    },

                    {
                        "targets": 7,
                        "orderable": false,
                        "className": "text-center",
                        "width": "200px",
                        "render": function (data, type, row) {
                            var image;

                            if (row.active == 1) {
                                image = '{{asset('new_assets/images/stop-fill.png')}}';
                            } else {
                                image = '{{asset('new_assets/images/stop.png')}}';
                            }
                            // return 'dss';
                            return   '<a href="javascript:;" class="status_msg active-confirm" data-message="' +
                                row.active +
                                '" data-id="' +
                                row.id +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<img src="' +
                                image +
                                '" alt="Stop" width="16" />' +
                                ' </a>'
                            // return " <a href='javascript:;'  data-message='" +
                            //     row.active +
                            //     "'  data-id='" +
                            //     row.id +
                            //     "' data-placement='top'  data-toggle='tooltip'  title='تفعيل والغاء '" +
                            //     '<img src="' +
                            //     image +
                            //     '" alt="Stop" width="16" />' +
                            //     "</a>" +
                            //
                            //     ""
                        },
                    },
                        @endif

                        @if (Auth::user()->can('items_add_delete'))
                    {
                        @if (Auth::user()->can('items_add_edit'))
                        "targets": 8,
                        @else
                        "targets": 6,
                        @endif
                        "orderable": false,
                        "width": "200px",
                        "className": "text-center",
                        "render": function (data, type, row) {
                            return   '<a href="javascript:;" class="text-danger delete-confirm" data-message="' +
                                '{{trans("file.Delete")}}' +
                                '" data-id="' +
                                row.id +
                                '" data-placement="top" data-toggle="tooltip" title="{{trans("panel.activeAndUnActive")}}"> ' +
                                '<i class="fa fa-trash fa-fw"></i>' +
                                ' </a>'
                            // return '';
                        },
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

            $('#DataTables_Table_3_filter input').unbind();
            $('#DataTables_Table_3_filter input').bind('keyup', function (e) {
                if (e.keyCode == 13) {
                    DT3.search(this.value).draw();
                }
            });
            $("div.toolbar3").html("<select class='form-control mt-2 ml-4' id='tb3_select' name='tb3_select'>" +
                "<option value='1'>{{trans('panel.all')}}</option>" +
                "<option selected value='2'>{{trans('panel.isActive')}}</option>" +
                "<option value='3'>{{trans('panel.isUnActive')}}</option>" +
                "</select>").css('float','left');

            $('#tb3_select').change(function () {
                  DT3.ajax.reload();
            });





            $('.dataTable').on('click', '.clicks', function (e) {
                var t = $(this);
                var field = $(this).data('field');
                var title = $(this).data('title');
                var item_id = $(this).parent().parent().data('item_id');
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
                                                "{{trans('file.ServerError')}}"
                                        );
                                        return false;
                                    } else {
                                        t.find('lable').text(data);
                                    }


                                }
                            });
                        } else {
                            swal.showValidationMessage(
                                    "{{trans('file.InputError')}}"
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
                                            '{{trans('file.ServerError')}}'
                                        );
                                        return false;
                                    } else {
                                        t.find('lable').text(data);
                                    }


                                }
                            });
                        } else {
                            swal.showValidationMessage(
                                    "{{trans('file.InputError')}}"
                            );
                            return false;
                        }

                    },
                    allowOutsideClick: () => !swal.isLoading()
                }).then((result) => {

                });
            });

            $('.dataTable ').on('change', 'select[name=feature_id]', function () {
                var item_id = $(this).parent().parent().parent().data('item_id');
                var t = $(this);
                var feature_id = $(this).val();
                $.ajax({
                    url: '{{ route('items.liveUpdate') }}',
                    type: 'post',
                    data: {
                        'item_id': item_id,
                        'field': 'feature_id',
                        'value': feature_id,
                    },
                    success: function (data) {
                        if (data == -1) {
                            alert(        '{{trans('file.ServerError')}}')
                            return false;
                        }

                    }
                });
            });

            $('.allItems ').on('change', 'select[name=lang_id]', function () {
                var item_id = $(this).data('item_id');
                var t = $(this);
                var lang_id = $(this).val();

                $.ajax({
                    url: '{{ route('items.liveUpdate') }}',
                    type: 'post',
                    data: {
                        'item_id': item_id,
                        'field': 'lang',
                        'value': lang_id,
                    },
                    success: function (data) {
                        if (data == -1) {
                            alert(     '{{trans('file.ServerError')}}')
                            return false;
                        }

                    }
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
