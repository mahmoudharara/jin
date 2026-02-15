@extends('panel.layouts.index',['sub_title' => 'الطلبات','is_active'=>'orders'])
@push('panel_css')
    <link href="{{asset('panel/css/summernote.css')}}" rel="stylesheet" type="text/css"/>
    {!! HTML::style('panel/css/jasny-bootstrap.min.css') !!}
    <style>
        .table_prescription {
            border: 0;
        }

        .table_prescription td,
        .table_prescription th {
            padding: 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
            text-align: center;
        }

        .table_prescription thead th {
            background-color: #508CB4;
            color: #fff;
            border: 1px solid #FFF;
        }

        .table_prescription thead th:first-of-type {
            border: 0px;
            background-color: #FFF;
        }

        .table_prescription tbody td {
            padding: 0;
            border: 1px solid #508cb4;
        }

        .table_prescription tbody td.bg-color {
            background-color: #508CB4;
            color: #fff;
        }

        .table_prescription tbody tr:not(:last-of-type) td.bg-color {
            border-bottom: 1px solid;
        }
    </style>
@endpush

@section('main')

    <!--begin::Form-->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    @php
        $item = isset($order) ? $order: null;
    @endphp
    {!! Form::open(['method'=>isset($order) ? 'PUT' : 'POST', 'url'=> url()->current() , 'to'=> url()->current() ,  'class'=>'form-horizontal','id'=>'form']) !!}
    <!--begin::Form-->
        <div class="row">
            <div class="col-md-12">

                <!--begin::Portlet-->
                <div class="kt-portlet">
                    <div class="kt-portlet__head align-items-center">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                التفاصيل
                            </h3>
                        </div>
                        <a class="btn btn-info" id="printInvoice" href="#"><i class="fa fa-file-pdf-o"></i>طباعة فاتورة</a>
                        {{--                        {{route('panel.orders.edit.bill',$item->id)}}--}}
                    </div>

                    <div class="kt-portlet__body">

                        <!--begin:: Widgets/Applications/User/Profile3-->
                        <div class="kt-portlet">
                            <div class="kt-portlet__body">
                                <div class="kt-widget kt-widget--user-profile-3">
                                    <div class="kt-widget__top">
                                        <div class="kt-widget__media kt-hidden-">
                                            <img src="{{asset('front/images/user-icon.png')}}" alt="image">
                                        </div>
                                        <div class="kt-widget__content">
                                            <div class="kt-widget__head">
                                                <a href="#" class="kt-widget__username">
                                                    {{@$order->user->name}}
                                                    {{--                                                    <i class="flaticon2-correct kt-font-success"></i>--}}
                                                </a>
                                                <div class="kt-widget__action">
                         <span class="status">
                        <span class="kt-switch kt-switch--outline kt-switch--icon kt-switch--brand ">
                        <label class="mb-0">إستلام الطلب
                        <input type="checkbox" {{$order->in_progress!=null?'checked':''}} id="status" name=""
                               class="operations">
                        <input value="{{$order->id}}" type="hidden" class="id_hidden" data-operation="in_progress">
                        <span>

                        </span>
                        </label>
                        </span>
                        </span>
                                                    <span class="status">
                        <span class="kt-switch kt-switch--outline kt-switch--icon kt-switch--brand ">
                        <label class="mb-0">قيد التوصيل
                        <input type="checkbox" {{$order->in_delivered!=null?'checked':''}} id="status" name=""
                               class="operations">
                        <input value="{{$order->id}}" type="hidden" class="id_hidden" data-operation="in_delivered">
                        <span>

                        </span>
                        </label>
                        </span>
                        </span>
                                                    <span class="status">
                        <span class="kt-switch kt-switch--outline kt-switch--icon kt-switch--brand ">
                        <label class="mb-0">تم التوصيل
                        <input type="checkbox" {{$order->delivered!=null?'checked':''}} id="status" name=""
                               class="operations">
                        <input value="{{$order->id}}" type="hidden" class="id_hidden" data-operation="delivered">
                        <span>

                        </span>
                        </label>
                        </span>
                        </span>
                                                </div>
                                            </div>
                                            <div class="kt-widget__subhead">
                                                <a href="#"><i class="flaticon2-new-email"></i>{{@$order->user->mobile}}
                                                </a>
                                                {{--                                                <a href="#"><i class="flaticon2-calendar-3"></i>PR Manager </a>--}}
                                                {{--                                                <a href="#"><i class="flaticon2-placeholder"></i>Melbourne</a>--}}
                                            </div>

                                        </div>
                                    </div>
                                    <div class="kt-widget__bottom">
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-time"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">تاريخ الطلب</span>
                                                <span class="kt-widget__value"><span></span>{{$order->created_at}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon2-delivery-truck"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">سعر التوصيل</span>
                                                <span class="kt-widget__value"><span></span>{{$order->delivery_price}}</span>
                                            </div>
                                        </div>
                                        @if($order->pay_type == 3 )
                                            <div class="kt-widget__item">
                                                <div class="kt-widget__icon">
                                                    <i class="flaticon2-delivery-truck"></i>
                                                </div>
                                                <div class="kt-widget__details">
                                                    <span class="kt-widget__title">مقدار عمولة الدفع عند الإستلام</span>
                                                    <span class="kt-widget__value"><span></span>{{$order->payment_on_receipt_commission}}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-cart"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">فيمة الضريبة</span>
                                                <span class="kt-widget__value"><span></span>{{$order->tax_amount}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-coins"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">إجمالي الطلب</span>
                                                <span class="kt-widget__value"><span></span>{{$order->amount_total}}</span>
                                            </div>
                                        </div>

                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-business"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">طريقة الدفع</span>
                                                <span class="kt-widget__value"><span></span>
                                                    {{$order->pay_text }} </span>
                                            </div>
                                        </div>

                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-confetti"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">الدولة</span>
                                                <span class="kt-widget__value"><span></span>{{$order->country->name}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-pie-chart"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">المدينة</span>
                                                <span class="kt-widget__value"><span></span>{{$order->city->name}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-chat-1"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">المنطقة</span>
                                                <span class="kt-widget__value kt-font-brand">{{$order->region??'-'}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-file-2"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">عدد المنتجات</span>
                                                <span class="kt-widget__value kt-font-brand">{{$order->items()->count()}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-pie-chart"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">حالة الطلب</span>
                                                <span class="kt-widget__value"><span></span>{{@$order->status}}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-pie-chart"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">تاريخ التوصيل</span>
                                                <span class="kt-widget__value"><span></span>{!! @$order->deliveryTime() !!}</span>
                                            </div>
                                        </div>
                                        <div class="kt-widget__item">
                                            <div class="kt-widget__icon">
                                                <i class="flaticon-confetti"></i>
                                            </div>
                                            <div class="kt-widget__details">
                                                <span class="kt-widget__title">كود الخصم</span>
                                                @if ($order->has_discount_code)
                                                    @php
                                                    $code=@$order->getDiscountCode();
                                                    @endphp
                                                    <span class="kt-widget__value"><span></span>{!! $code->code.'('.$code->discount.'%)' !!}</span>

                                                @else
                                                    <span class="kt-widget__value"><span></span>لا يوجد</span>

                                                @endif
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--end:: Widgets/Applications/User/Profile3-->

                        <!--begin:: Widgets/Best Sellers-->
                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        المنتجات
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="kt_widget5_tab1_content" aria-expanded="true">
                                        <div class="kt-widget5">
                                            @foreach($order->items as $item)

                                                @if (@$item->item->id)
                                                    @if($item->prescription->id)
                                                        <div class="row" style="direction: ltr">

                                                            <a class="btn btn-info prescription-print" href="#"
                                                               data-url="{{route('panel.orders.edit.item-bill',['id'=>$order->id,'item_id'=>$item->id])}}"><i
                                                                        class="fa fa-file-pdf-o"></i>طباعة قسيمة منتج
                                                            </a>
                                                            <a class="btn btn-success prescription-send mx-3" href="#"
                                                               data-url="{{route('panel.orders.edit.item-send',['id'=>$order->id,'item_id'=>$item->id])}}"><i
                                                                        class="fa fa-file-pdf-o"></i>ارسال قسيمة منتج
                                                            </a>

                                                        </div>
                                                    @endif
                                                    <div class="kt-widget5__item row">
                                                        <div class="kt-widget5__content">
                                                            <div class="kt-widget5__pic">
                                                                <img class="kt-widget7__img"
                                                                     src="{{ $item->item->main_image['name'] ? image_url($item->item->main_image['name']) : front_url('images/image-defult.jpeg') }}"
                                                                     alt="">
                                                            </div>
                                                            <div class="kt-widget5__section">
                                                                <a class="kt-widget5__title">
                                                                    {{$item->item->name}}
                                                                </a>
                                                                @if($item->item->type)
                                                                    <div class="kt-widget5__info">
                                                                        <span>النوع:</span>
                                                                        <span class="kt-font-info">{{$item->item->type->value??'-'}}</span>
                                                                    </div>
                                                                @endif
                                                                @if($item->item->brand)
                                                                    <div class="kt-widget5__info">
                                                                        <span>الماركة:</span>
                                                                        <span class="kt-font-info">{{$item->item->brand->value??'-'}}</span>
                                                                    </div>
                                                                @endif
                                                                @if($item->color)
                                                                    <div class="kt-widget5__info">
                                                                        <span>اللون:</span>
                                                                        <span class="kt-font-info">{{$item->color->name??'-'}}</span>
                                                                    </div>
                                                                @endif
                                                                @if($item->lens)
                                                                    <div class="kt-widget5__info">
                                                                        <span>العدسة:</span>
                                                                        <span class="kt-font-info">{{$item->lens->name??'-'}}</span>
                                                                    </div>
                                                                @endif
                                                                @if($item->degree_of_magnification)
                                                                    <div class="kt-widget5__info">
                                                                        <span>درجة السفير:</span>
                                                                        <span class="kt-font-info">{{$item->degree_of_magnification??'-'}}</span>
                                                                    </div>
                                                                @endif

                                                                @if($item->sphere_degree && $item->sphere_degree != 0)
                                                                    <div class="kt-widget5__info">
                                                                        <span>درجة السفير:</span>
                                                                        <span class="kt-font-info">{{$item->sphere_degree}}</span>
                                                                    </div>
                                                                @endif
                                                                <div class="kt-widget5__info">
                                                                    <span>العدد:</span>
                                                                    <span class="kt-font-info">{{$item->amount}}</span>
                                                                </div>
                                                                <div class="kt-widget5__info">
                                                                    <span>السعر قبل الضريبة:</span>
{{--                                                                    @if($item->product_type == \App\ContactLenses::class && (($item->use == 6 ) ||($item->use == 7) ||($item->use == 1 && $item->sphere_degree != 0) ) )--}}
{{--                                                                        <span class="kt-font-info">{{json_decode($item->json_data)->price_spheres}}</span>--}}

{{--                                                                    @else--}}
{{--                                                                        <span class="kt-font-info">{{json_decode($item->json_data)->price}}</span>--}}

{{--                                                                    @endif--}}
                                                                    <span class="kt-font-info">{{$item->total_before_tax}}</span>

                                                                </div>
                                                                <div class="kt-widget5__info">
                                                                    <span>نسبة الضريبة:</span>
                                                                    <span class="kt-font-info">{{@json_decode($item->json_data)->tax_catagory->rate??0}} %</span>
                                                                </div>
                                                                <div class="kt-widget5__info">
                                                                    <span>قيمة الضريبة:</span>
                                                                    <span class="kt-font-info">{{(( @json_decode($item->json_data)->tax_catagory->rate??0)/100) * ($item->total_before_tax??$item->total) }}</span>
                                                                </div>
{{--                                                                <div class="kt-widget5__info">--}}
{{--                                                                    <span>السعر:</span>--}}
{{--                                                                    @if($item->product_type == \App\ContactLenses::class && (($item->use == 6 ) ||($item->use == 7) ||($item->use == 1 && $item->sphere_degree != 0) ) )--}}
{{--                                                                        <span class="kt-font-info">{{json_decode($item->json_data)->price_spheres}}</span>--}}

{{--                                                                    @else--}}
{{--                                                                        <span class="kt-font-info">{{json_decode($item->json_data)->price}}</span>--}}

{{--                                                                    @endif--}}
{{--                                                                </div>--}}
                                                                <div class="kt-widget5__info">
                                                                    <span>السعر الإجمالي:</span>
                                                                    @if($item->discount)
    {{--                                                                        <span class="product-specification-item-desc  ">{{$item->total_before_discount }} @lang('lang.riyal')</span>--}}
    {{--                                                                        <span class="product-specification-item-desc  ">{{$item->total}} @lang('lang.riyal')</span>--}}
                                                                        <span class="kt-font-danger discount_products"  style="text-decoration: line-through;">{{$item->total_before_discount }}</span>
                                                                        <span class="kt-font-info">{{$item->total}}</span>

                                                                    @else
{{--                                                                        <span class="product-specification-item-desc  ">{{$item->total}} @lang('lang.riyal')</span>--}}
                                                                        <span class="kt-font-info" >{{$item->total}}</span>

                                                                    @endif

                                                                </div>
                                                                @if($item->use_name)
                                                                    <div class="kt-widget5__info">
                                                                        <span>الإستخدام:</span>
                                                                        <span class="kt-font-info">{{$item->use_name??'-'}}</span>
                                                                    </div>
                                                                @endif
                                                                @if ($item->color_id)
                                                                    <div class="kt-widget5__info">
                                                                        <span>اللون:</span>
                                                                        <span class="kt-font-info">{{$item->color_id ? $item->color->value : ''}}</span>
                                                                    </div>
                                                                @endif
                                                                @if ($item->size_id)
                                                                    <div class="kt-widget5__info">
                                                                        <span>الحجم:</span>
                                                                        <span class="kt-font-info">{{$item->size_id ? $item->size->value : ''}}</span>
                                                                    </div>
                                                                @endif
                                                                @if($item->file_name)
                                                                    <div class="kt-widget5__info">
                                                                        <span>ملف الوصفة:</span>
                                                                        <a href="{{route('download.image',$item->file_name)}}"
                                                                           target="_blank" class="kt-font-info">اضغط
                                                                            للتحميل</a>
                                                                    </div>
                                                                @endif

                                                            </div>
                                                        </div>
                                                        <table cellpadding="0" cellspacing="0" style="    margin-top: 20px;">
                                                            @if(count($item->orderItemLensAddition))
                                                                <tr class="heading" style="font-size: 16px; font-weight: bold;">
                                                                    <td style="padding: 10px">

                                                                        اسم الاضافة
                                                                    </td>

                                                                    <td>
                                                                        السعر
                                                                    </td>

                                                                </tr>
                                                                @foreach($item->orderItemLensAddition as $addition)

                                                                    <tr class="item">
                                                                        <td style="padding: 10px">
                                                                            {{json_decode($addition->json_data)->title  }}
                                                                            @if($addition->additionColor)
                                                                                {{$addition->additionColor->title}}
                                                                            @endif

                                                                        </td>


                                                                        <td>
                                                                            {{json_decode($addition->json_data)->price  }}
                                                                        </td>
                                                                    </tr>

                                                                @endforeach
                                                            @endif
                                                        </table>
                                                        <div class="kt-widget5__content" style="max-width: 550px">
                                                            @if($item->prescription->id)

                                                                <table class="table table-bordered table_prescription"
                                                                       style="">
                                                                    <thead>
                                                                    <tr>

                                                                        <th width="18%" class="py-0"></th>
                                                                        <th width="20%" class="py-0">SPH</th>
                                                                        <th width="20%" class="py-0">CYL</th>
                                                                        <th width="20%" class="py-0">AXIS</th>
                                                                        <th width="20%" class="py-0">ADD</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr>
                                                                        <td class="bg-color">Right</td>
                                                                        <td>{{$item->prescription->sphere_R}}</td>
                                                                        <td>{{$item->prescription->cylinder_R}}</td>
                                                                        <td>{{$item->prescription->axis_R}}</td>
                                                                        <td>{{$item->prescription->add_R}}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="bg-color">Left</td>
                                                                        <td>{{$item->prescription->sphere_L}}</td>
                                                                        <td>{{$item->prescription->cylinder_L}}</td>
                                                                        <td>{{$item->prescription->axis_L}}</td>
                                                                        <td>{{$item->prescription->add_L}}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="bg-color">IPD</td>
                                                                        <td>
                        <span class="d-flex align-items-center justify-content-center">
                            <span></span>
                            <span class="px-1">/</span>
                            <span></span>
                        </span>
                                                                        </td>
                                                                        <td colspan="2"
                                                                            class="text-name_prescription">{{$item->prescription->name}}</td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            @endif
                                                        </div>
                                                    </div>

                                                @endif

                                            @endforeach

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!--end:: Widgets/Best Sellers-->

                    </div>

                </div>

                <!--end::Portlet-->
            </div>

        </div>
        {!! Form::close() !!}

    </div>

    <!-- end:: Content -->
    <!--end::Form-->

    <!--begin::Modal-->
    <div class="modal fade" id="kt_modal_4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form id="modalForm" action="" method="post">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-sm-12">المعمل</label>
                            <div class="col-9">
                                <select class="form-control kt-selectpicker" title="حدد المعمل الذي تريد الارسال له"
                                        name="lab_id[]" multiple required>
                                    @foreach($labs as $lab)
                                        <option value="{{$lab->id}}">{{$lab->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">ارسال</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!--end::Modal-->

@stop
@push('panel_js')
    {!! HTML::script('panel/js/jasny-bootstrap.min.js') !!}
    {!! HTML::script('panel/js/jasny.js') !!}
    <script src="{{asset('panel/js/post.js')}}"></script>
    <script src="{{asset('/panel/js/summernote.js')}}"></script>
    <script>
        $(document).on('click', '.operations', function () {
            var route = $(this).data('url');
            var operation = $(this).data('operation');
            // alert(lang);
            $.ajax({
                type: 'POST',
                url: route,
                data: {'operation': operation},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    location.href = route + '?lang=' + lang;

                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        });
    </script>
    <script>
        $('#kt_inbox_reply_editor').summernote({focus: true, height: 300,});
    </script>

    <script>
        $('#printInvoice').click(function () {
            //
            var printWindow = window.open(' {{route('panel.orders.edit.bill',$order->id)}}', 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
            printWindow.addEventListener('load', function () {
                printWindow.print();
                // printWindow.close();
            }, true);
            // alert("ss")
        });
        $('.prescription-print').click(function () {
            var url = $(this).data('url');

            var printWindow = window.open(url, 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
            printWindow.addEventListener('load', function () {
                printWindow.print();
                // printWindow.close();
            }, true);
            // alert("ss")
        });
        $(document).on('click', '.operations', function () {
            var id_route = $(this).parents('.kt-switch').find('.id_hidden').val();
            var route = "{{route('panel.orders.operations')}}";
            var operation = $(this).parents('.kt-switch').find('.id_hidden').data('operation');
            // var operation = $(this).data('operation');
            // alert(lang);
            $.ajax({
                type: 'POST',
                url: route,
                data: {'operation': operation, 'id': id_route},
                // contentType: false,
                // processData: false,
                success: function (data) {
                    location.reload();
                }
            }).fail(function (jqXhr) {
            }).always(function () {
            });
        });

        $('.prescription-send').click(function () {
            var url = $(this).data('url');
            $('#kt_modal_4').find('form').attr('action', url);
            $('#kt_modal_4').modal('show');
        });

        $('#modalForm').submit(function (e) {
            e.preventDefault();
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            var data = $(this).serialize();
            KTApp.blockPage();
            $.ajax({
                type: method,
                url: url,
                data: data,
                success: function (data) {
                    if (data.status){
                        Swal.fire({
                            title: data.message,
                            confirmButtonText: "موافق",
                            type: 'success',
                        }).then(function (result) {
                            KTApp.unblockPage();
                        })
                    }else{
                        Swal.fire({
                            title: data.message,
                            confirmButtonText: "موافق",
                            type: 'error',
                        }).then(function (result) {
                            KTApp.unblockPage();
                        })
                    }

                }
            }).fail(function (jqXhr) {
                Swal.fire({
                    title: jqXhr.responseJSON.message,
                    confirmButtonText: "موافق",
                    type: 'error',
                }).then(function (result) {
                    KTApp.unblockPage();
                })
            }).always(function () {
            });
        })
    </script>

@endpush
