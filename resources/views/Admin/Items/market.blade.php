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
                        <h1>{{trans('panel.marketManagment')}}/
                            @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                {{ $category->name_ar }}
                            @else
                                {{ $category->name_tr }}
                            @endif
                        </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">

                <div class="btn-top mr-auto mb-2">
                    <a href="{{route('items.add')}}" class="btn btn-primary">{{trans('panel.newItem')}}</a>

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
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable table1" cellspacing="10">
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

                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.subCategory')}}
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
                                    <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i>
                                    </th>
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
                            @foreach($data as $item)

                                @if(request()->get('s_type') == 1)
                                    <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                        <th scope="row">
                                            <input type="checkbox" name="items_box[]" id="items_box" class="checkboxes"
                                                   value="{{ $item->id }}" title="ch"/>
                                        <td>
                                            <div class="media align-items-center">
                                                <figure>
                                                    <img src="{{ env('Upload_URL').$item->image }}"
                                                         alt="{{ $item->name_ar }}">
                                                </figure>
                                                <div class="media-body">
                                                    <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                                    <h5 class="mt-0">[{{ $item->unit_name_ar }}]</h5>
                                                </div>
                                            </div>
                                        </td>
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="  {{trans('panel.priceUpdate')}}" data-field="price">--}}
                                        {{--                                            <span>TL</span> <lable>{{ $item->price }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.priceUpdateAfterDiscount')}}" data-field="discount_price">--}}
                                        {{--                                            <span>TL</span> <lable >{{ $item->discount_price }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.updateLimitOfBuy')}}" data-field="highest_quantity">--}}
                                        {{--                                            <lable>{{ $item->highest_quantity }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}

                                        <td>
                                            <div class="lable-me clicks" data-title=" {{trans('panel.Barcode')}} " data-field="barcode">
                                                <lable>{{ $item->barcode }}</lable>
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
                                        <td>
                                            <div class="form-group lable-me lable-fet">
                                                <select class="form-control" name="sub_category_id">
                                                    <option value="0"></option>
                                                    @foreach($subCategories as $subCategory)
                                                        <option {{ $item->sub_category_id == $subCategory->id ? 'selected' : '' }} value="{{ $subCategory->id }}">{{ $subCategory->name_ar }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </td>
                                        <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                            {{ $item->active == 1 ? trans('panel.isActive') : trans('panel.isUnActive') }}
                                        </td>

                                        {{--<td class="text-center ordered_item">
                                            {{ $item->ordered }}
                                        </td>--}}


                                        <td class="text-center">
                                            <a href="{{route('items.edit',$item->id)}}" class="text-warning"><i
                                                        class="fa fa-edit fa-fw"></i></a>

                                        </td>

                                        <td class="text-center">
                                            <a href="javascript:;" class="status_msg active-confirm"
                                               data-message="{{$item->active}}" data-id="{{$item->id}}"
                                               data-placement="top" data-toggle="tooltip"
                                               title="{{trans('panel.activeAndUnActive')}}">
                                                <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}"
                                                     alt="Stop" width="16"/>
                                            </a>
                                        </td>

                                        <td class="text-center">
                                            <a href="javascript:;" class="text-danger delete-confirm"
                                               data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i
                                                        class="fa fa-trash fa-fw"></i></a>
                                        </td>
                                    </tr>

                                @elseif(request()->get('s_type') == 2)
                                    @if($item->active == 1)
                                        <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                            <th scope="row">
                                                <input type="checkbox" name="items_box[]" id="items_box"
                                                       class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                            <td>
                                                <div class="media align-items-center">
                                                    <figure>
                                                        <img src="{{ env('Upload_URL').$item->image }}"
                                                             alt="{{ $item->name_ar }}">
                                                    </figure>
                                                    <div class="media-body">
                                                        <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                                        <h5 class="mt-0">[{{ $item->unit_name_ar }}]</h5>
                                                    </div>
                                                </div>
                                            </td>
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="  {{trans('panel.priceUpdate')}}" data-field="price">--}}
                                            {{--                                            <span>TL</span> <lable>{{ $item->price }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.priceUpdateAfterDiscount')}}" data-field="discount_price">--}}
                                            {{--                                            <span>TL</span> <lable >{{ $item->discount_price }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.updateLimitOfBuy')}}" data-field="highest_quantity">--}}
                                            {{--                                            <lable>{{ $item->highest_quantity }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}

                                            <td>
                                                <div class="lable-me clicks" data-title=" {{trans('panel.Barcode')}} " data-field="barcode">
                                                    <lable>{{ $item->barcode }}</lable>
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
                                            <td>
                                                <div class="form-group lable-me lable-fet">
                                                    <select class="form-control" name="sub_category_id">
                                                        <option value="0"></option>
                                                        @foreach($subCategories as $subCategory)
                                                            <option {{ $item->sub_category_id == $subCategory->id ? 'selected' : '' }} value="{{ $subCategory->id }}">{{ $subCategory->name_ar }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </td>
                                            <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                                {{ $item->active == 1 ? trans('panel.isActive') : trans('panel.isUnActive') }}
                                            </td>

                                            {{--<td class="text-center ordered_item">
                                                {{ $item->ordered }}
                                            </td>--}}

                                            @if (Auth::user()->can('items_add_edit'))
                                                <td class="text-center">
                                                    <a href="{{route('items.edit',$item->id)}}" class="text-warning"><i
                                                                class="fa fa-edit fa-fw"></i></a>

                                                </td>

                                                <td class="text-center">
                                                    <a href="javascript:;" class="status_msg active-confirm"
                                                       data-message="{{$item->active}}" data-id="{{$item->id}}"
                                                       data-placement="top" data-toggle="tooltip"
                                                       title="{{trans('panel.activeAndUnActive')}}">
                                                        <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}"
                                                             alt="Stop" width="16"/>
                                                    </a>
                                                </td>
                                            @endif
                                            @if (Auth::user()->can('items_add_delete'))
                                            <td class="text-center">
                                                <a href="javascript:;" class="text-danger delete-confirm"
                                                   data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i
                                                            class="fa fa-trash fa-fw"></i></a>
                                            </td>
                                            @endif
                                        </tr>
                                    @endif
                                @elseif(request()->get('s_type') == 3)
                                    @if($item->active == 0)
                                        <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                            <th scope="row">
                                                <input type="checkbox" name="items_box[]" id="items_box"
                                                       class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                            <td>
                                                <div class="media align-items-center">
                                                    <figure>
                                                        <img src="{{ env('Upload_URL').$item->image }}"
                                                             alt="{{ $item->name_ar }}">
                                                    </figure>
                                                    <div class="media-body">
                                                        <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                                        <h5 class="mt-0">[{{ $item->unit_name_ar }}]</h5>
                                                    </div>
                                                </div>
                                            </td>
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="  {{trans('panel.priceUpdate')}}" data-field="price">--}}
                                            {{--                                            <span>TL</span> <lable>{{ $item->price }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.priceUpdateAfterDiscount')}}" data-field="discount_price">--}}
                                            {{--                                            <span>TL</span> <lable >{{ $item->discount_price }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}
                                            {{--                                    <td>--}}
                                            {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.updateLimitOfBuy')}}" data-field="highest_quantity">--}}
                                            {{--                                            <lable>{{ $item->highest_quantity }}</lable>--}}
                                            {{--                                        </div>--}}
                                            {{--                                    </td>--}}

                                            <td>
                                                <div class="lable-me clicks" data-title="الباركود" data-field="barcode">
                                                    <lable>{{ $item->barcode }}</lable>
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
                                            <td>
                                                <div class="form-group lable-me lable-fet">
                                                    <select class="form-control" name="sub_category_id">
                                                        <option value="0"></option>
                                                        @foreach($subCategories as $subCategory)
                                                            <option {{ $item->sub_category_id == $subCategory->id ? 'selected' : '' }} value="{{ $subCategory->id }}">{{ $subCategory->name_ar }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </td>
                                            <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                                {{ $item->active == 1 ? trans('panel.isActive') : trans('panel.isUnActive') }}
                                            </td>

                                            {{--<td class="text-center ordered_item">
                                                {{ $item->ordered }}
                                            </td>--}}


                                            <td class="text-center">
                                                <a href="{{route('items.edit',$item->id)}}" class="text-warning"><i
                                                            class="fa fa-edit fa-fw"></i></a>

                                            </td>

                                            <td class="text-center">
                                                <a href="javascript:;" class="status_msg active-confirm"
                                                   data-message="{{$item->active}}" data-id="{{$item->id}}"
                                                   data-placement="top" data-toggle="tooltip"
                                                   title="{{trans('panel.activeAndUnActive')}}">
                                                    <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}"
                                                         alt="Stop" width="16"/>
                                                </a>
                                            </td>

                                            <td class="text-center">
                                                <a href="javascript:;" class="text-danger delete-confirm"
                                                   data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i
                                                            class="fa fa-trash fa-fw"></i></a>
                                            </td>
                                        </tr>
                                    @endif
                                @else
                                    <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                        <th scope="row">
                                            <input type="checkbox" name="items_box[]" id="items_box" class="checkboxes"
                                                   value="{{ $item->id }}" title="ch"/>
                                        <td>
                                            <div class="media align-items-center">
                                                <figure>
                                                    <img src="{{ env('Upload_URL').$item->image }}"
                                                         alt="{{ $item->name_ar }}">
                                                </figure>
                                                <div class="media-body">
                                                    <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                                    <h5 class="mt-0">[{{ $item->unit_name_ar }}]</h5>
                                                </div>
                                            </div>
                                        </td>
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="  {{trans('panel.priceUpdate')}}" data-field="price">--}}
                                        {{--                                            <span>TL</span> <lable>{{ $item->price }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.priceUpdateAfterDiscount')}}" data-field="discount_price">--}}
                                        {{--                                            <span>TL</span> <lable >{{ $item->discount_price }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}
                                        {{--                                    <td>--}}
                                        {{--                                        <div class="lable-me clicks" data-title="{{trans('panel.updateLimitOfBuy')}}" data-field="highest_quantity">--}}
                                        {{--                                            <lable>{{ $item->highest_quantity }}</lable>--}}
                                        {{--                                        </div>--}}
                                        {{--                                    </td>--}}

                                        <td>
                                            <div class="lable-me clicks" data-title=" {{trans('panel.Barcode')}} " data-field="barcode">
                                                <lable>{{ $item->barcode }}</lable>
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
                                        <td>
                                            <div class="form-group lable-me lable-fet">
                                                <select class="form-control" name="sub_category_id">
                                                    <option value="0"></option>
                                                    @foreach($subCategories as $subCategory)
                                                        <option {{ $item->sub_category_id == $subCategory->id ? 'selected' : '' }} value="{{ $subCategory->id }}">{{ $subCategory->name_ar }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </td>
                                        <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                            {{ $item->active == 1 ? trans('panel.isActive') : trans('panel.isUnActive') }}
                                        </td>

                                        {{--<td class="text-center ordered_item">
                                            {{ $item->ordered }}
                                        </td>--}}


                                        <td class="text-center">
                                            <a href="{{route('items.edit',$item->id)}}" class="text-warning"><i
                                                        class="fa fa-edit fa-fw"></i></a>

                                        </td>

                                        <td class="text-center">
                                            <a href="javascript:;" class="status_msg active-confirm"
                                               data-message="{{$item->active}}" data-id="{{$item->id}}"
                                               data-placement="top" data-toggle="tooltip"
                                               title="{{trans('panel.activeAndUnActive')}}">
                                                <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}"
                                                     alt="Stop" width="16"/>
                                            </a>
                                        </td>

                                        <td class="text-center">
                                            <a href="javascript:;" class="text-danger delete-confirm"
                                               data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i
                                                        class="fa fa-trash fa-fw"></i></a>
                                        </td>
                                    </tr>
                                @endif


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
                "dom": '<"toolbar">fltip',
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
            let s_type = "{{ request()->get('s_type') }}";
            let s1, s2, s3;
            if (s_type == 1) {
                s1 = 'selected';
            }
            if (s_type == 2) {
                s2 = 'selected';
            }
            if (s_type == 3) {
                s3 = 'selected';
            }
            $("div.toolbar").html("<select class='form-control mt-2 ml-4' id='tbl_select' name='tbl_select'>" +
                "<option " + s1 + " value='1'>الكل</option>" +
                "<option " + s2 + " value='2'>المفعلة</option>" +
                "<option " + s3 + " value='3'>الغير مفعلة</option>" +
                "</select>").css('float', 'left');

            $('#tbl_select').change(function () {
                let id = parseInt($(this).val());
                window.location.href = '{{ route('items.market',$id) }}' + '?s_type=' + id;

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
                    confirmButtonText: 'حفظ',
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

            $('.dataTable').on('change', 'select[name=feature_id]', function () {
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
                            alert({{trans('file.ServerError')}})
                            return false;
                        }

                    }
                });
            });
            $('.dataTable').on('change', 'select[name=sub_category_id]', function () {
                var item_id = $(this).parent().parent().parent().data('item_id');
                var t = $(this);
                var sub_category_id = $(this).val();
                $.ajax({
                    url: '{{ route('items.liveUpdate') }}',
                    type: 'post',
                    data: {
                        'item_id': item_id,
                        'field': 'sub_category_id',
                        'value': sub_category_id,
                    },
                    success: function (data) {
                        if (data == -1) {
                            alert({{trans('file.ServerError')}})
                            return false;
                        }

                    }
                });
            });


            /***** Sorted table1 ************/
            $("table.table1 tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    var page_id_array = new Array();
                    $('table.table1 tbody tr').each(function () {
                        page_id_array.push($(this).attr("id"));
                    });
                    //alert(page_id_array);
                    $.ajax({
                        url: "{{ route('items.market.sorted') }}",
                        method: "POST",
                        dataType: 'JSON',
                        data: {
                            page_id_array: page_id_array,
                            /*category_id : 1*/

                        },
                        success: function (data) {
                            /*for (var i=0; i<data.length; i++){
                                $('table.table1 tbody tr').each(function (e) {
                                   var id = parseInt($(this).attr('id'));
                                   if(id == data[i].id){
                                       alert(id + ' '+data[i].ordered);
                                       $(this).find('.ordered_item').text(data[i].ordered);
                                   }
                                });
                            }*/
                        }
                    });
                }
            });

            /***** Sorted table1 ************/
            $("table.table2 tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    var page_id_array = new Array();
                    $('table.table2 tbody tr').each(function () {
                        page_id_array.push($(this).attr("id"));
                    });
                    //alert(page_id_array);
                    $.ajax({
                        url: "{{ route('items.sorted') }}",
                        method: "POST",
                        dataType: 'JSON',
                        data: {
                            page_id_array: page_id_array,
                            category_id: 2

                        },
                        success: function (data) {
                            /*for (var i=0; i<data.length; i++){
                                $('table.table2 tbody tr').each(function (e) {
                                   var id = parseInt($(this).attr('id'));
                                   if(id == data[i].id){
                                       alert(id + ' '+data[i].ordered);
                                       $(this).find('.ordered_item').text(data[i].ordered);
                                   }
                                });
                            }*/
                        }
                    });
                }
            });

            /***** Sorted table1 ************/
            $("table.table3 tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    var page_id_array = new Array();
                    $('.table3 tbody tr').each(function () {
                        page_id_array.push($(this).attr("id"));
                    });
                    //alert(page_id_array);
                    $.ajax({
                        url: "{{ route('items.sorted') }}",
                        method: "POST",
                        dataType: 'JSON',
                        data: {
                            page_id_array: page_id_array,
                            category_id: 3

                        },
                        success: function (data) {
                            /*for (var i=0; i<data.length; i++){
                                $('table.table3 tbody tr').each(function (e) {
                                   var id = parseInt($(this).attr('id'));
                                   if(id == data[i].id){
                                       alert(id + ' '+data[i].ordered);
                                       $(this).find('.ordered_item').text(data[i].ordered);
                                   }
                                });
                            }*/
                        }
                    });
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

        });

    </script>
@endsection

