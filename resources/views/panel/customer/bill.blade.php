<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>لينتي - فاتورة </title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128+Text&display=swap" rel="stylesheet">

    <style>
        .invoice-box {
            max-width: 1000px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        /** RTL **/
        .rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .rtl table {
            text-align: right;
        }

        .rtl table tr td:nth-child(2) {
            text-align: left;
        }

        body {
            direction: rtl;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: right;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: left;
        }

        .mobile {
            direction: ltr;
        }

        .heading {
            text-align: center;
        }

        .total {

            font-size: 15px;
            font-weight: 700;
            background-color: #d7d7d7;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
<div class="invoice-box">
    <table cellpadding="0" cellspacing="0">
        <tr class="top">
            <td colspan="12">
                <table>
                    <tr>
                        <td class="title">
                            <img src="{{asset('logo.png')}}" style="width:45%; max-width:100px;">
                        </td>

                        <td>
                            فاتورة رقم # :
                            <span style="display:block;font-family: 'Libre Barcode 128 Text', cursive; font-size: 50px;padding: 15px 0px;">{{$order->id * 5000 }}</span>
                            الرقم الضريبي : {{$settings->where('key',  'tax_number')->first()->value ?? '' }}<br>
                            تاريخ الطلب : {{get_date_from_timestamp($order->created_at)}}<br>
                            تاريخ التوصيل : {!! @$order->deliveryTime() !!}<br>
                            اجمالي عدد المنتجات : {{ $order->items_count??0 }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr class="information">
            <td colspan="12">
                <table>
                    <tr>
                        <td>

                            {{$settings->where('key',  'title_ar')->first()->value ?? ''}}<br>
                            {{$settings->where('key',  'address_ar')->first()->value ?? ''}}<br>
                            {{$settings->where('key',  'phone')->first()->value ?? ''}}<br>
                            {{$settings->where('key',  'email')->first()->value ?? ''}}


                        </td>

                        <td>
                            {{@$order->user->name}}<br>
                            {{$order->country->name.'-'.$order->city->name . ((isset($order->region)) ? '-'.$order->region : '') }}
                            <br>
                            {{@$order->user->full_mobile}}<br>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr class="heading">
            <td>
                حالة الدفع
            </td>

            <td colspan="2">
                {{$order->pay_text}}
            </td>
            <td></td>
        </tr>

        {{--        <tr class="details">--}}
        {{--            <td>--}}
        {{--                Check--}}
        {{--            </td>--}}

        {{--            <td>--}}
        {{--                1000--}}
        {{--            </td>--}}
        {{--        </tr>--}}

        <tr class="heading  ">
            <td>
                اسم المنتج
            </td>
            <td>
                رقم المنتج
            </td>

            <td>
                القسم
            </td>
            <td>
                الماركة
            </td>

            <td>
                اللون
            </td>
            <td>
                الحجم
            </td>
            <td>
                العدد
            </td>
            <td>
                سعر المنتج
            </td>
            <td>
                نسبة الضريبة
            </td>
            <td>
                قيمة الضريبة
            </td>

            <td>
                نسبة الخصم
            </td>
            <td>
                قيمة الخصم
            </td>

            <td>
                الإجمالي
            </td>
        </tr>


        @foreach($order->items as $item)
            <tr class="item">
                <td>
                    {{$item->item->name}}
                    @if ($item->degree_of_magnification)
                        {{ ' ( '. $item->degree_of_magnification . ' ) '}}
                    @endif

                    @if ($item->sphere_degree)
                        {{ ' ( '. $item->sphere_degree . ' ) '}}
                    @endif
                </td>

                <td>
                    {{$item->item->id}}

                </td>
                <td>
                    {{$item->type_name}}

                </td>
                <td>
                    @if ($item->item->brand)
                        {{$item->item->brand['value']}}
                    @else
                        ---
                    @endif
                </td>
                <td>
                    @if ($item->color_id)
                        {{$item->color_id ? $item->color->value : '---'}}
                    @else
                        ---
                    @endif
                </td>
                <td>
                    @if ($item->size_id)
                        {{$item->size_id ? $item->size->value : '---'}}
                    @else
                        ---
                    @endif
                </td>
                <td>
                    {{$item->amount}}
                </td>
                <td>
                    @if($item->product_type == \App\ContactLenses::class && ( ($item->use == 6 ) ||($item->use == 7) || ($item->use == 1 && $item->sphere_degree != 0) ))
                        @php
                            $price = (@json_decode($item->json_data)->price_spheres_before_tax ?? @json_decode($item->json_data)->price_spheres);
                     if ($item->use == 6){
                $price =$price + ( @json_decode($item->json_data)->addition_price ?? 0);
            }
                        @endphp
                        {{ $price }}
                    @else
                        {{json_decode($item->json_data)->price_before_tax??(json_decode($item->json_data)->price * $item->amount )}}
                    @endif
                </td>

                <td>
                    {{@json_decode($item->json_data)->tax_catagory->rate??0}}%
                </td>
                <td>
                    {{--                    @if($item->product_type == \App\ContactLenses::class && ( ($item->use == 6 ) ||($item->use == 7) || ($item->use == 1 && $item->sphere_degree != 0) ))--}}
                    {{--                        {{ @json_decode($item->json_data)->price_spheres  }}--}}
                    {{--                    @else--}}
                    {{--                        {{ @json_decode($item->json_data)->price * $item->amount }}--}}
                    {{--                    @endif--}}
                    {{@$item->tax_amount}}
                </td>

                <td>
                    {{@$item->discountCode->discount??0}}%
                </td>
                <td>
                    {{ $item->discount_amount }}
                </td>


                <td>
                    {{@$item->total}}
                </td>
            </tr>
            @if($item->lens_id)
                <tr class="item">
                    <td>
                        {{json_decode($item->lesn_json_data)->name  }}

                    </td>
                    <td></td>
                    <td>
                        عدسة
                    </td>
                    <td>---
                    </td>
                    <td>---
                    </td>
                    <td>
                        1
                    </td>
                    <td>
                        {{ $item->prescription->add_R || $item->prescription->add_L ? json_decode($item->lesn_json_data)->price + @json_decode($item->lesn_json_data)->addition_price : json_decode($item->lesn_json_data)->price }}


                    </td>
                    <td>
                        {{--                        {{json_decode($item->lesn_json_data)->price}}--}}
                        ---
                    </td>
                </tr>
            @endif

            @if(count($item->orderItemLensAddition))
                @foreach($item->orderItemLensAddition as $addition)

                    <tr class="item">
                        <td>
                            {{json_decode($addition->json_data)->title  }}
                            @if($addition->additionColor)
                                {{$addition->additionColor->title}}
                            @endif
                        </td>

                        <td>
                            اضافة عدسة
                        </td>
                        <td></td>
                        <td>---
                        </td>
                        <td>---
                        </td>
                        <td>
                            1
                        </td>
                        <td>
                            {{json_decode($addition->json_data)->price  }}
                        </td>
                        <td>
                            {{--                        {{json_decode($addition->json_data)->price  }}--}}
                            ---
                        </td>
                    </tr>

                @endforeach
            @endif


        @endforeach


        <tr class=" ">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3">
                المجموع قبل الضريبة : {{$order->amount_total_before_tax.'  ريال  '}}
            </td>
        </tr>

        <tr class=" ">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3">
                قيمة الضريبة : {{$order->tax_amount.'  ريال  '}}
            </td>
        </tr>
        <tr class=" ">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3">
                اجمالي الخصم : {{$order->discount_amount .'  ريال  '}}
            </td>
        </tr>
        <tr class=" ">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3">
                قيمة الشحن : {{$order->delivery_price.'  ريال  '}}
            </td>
        </tr>
        @if ($order->payment_on_receipt_commission)
            <tr class=" " style="margin-top: 5px!important;">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>

                <td class="total" colspan="3">
                    عمولة الدفع عند الاستلام : {{( $order->payment_on_receipt_commission ) .' ريال '}}
                </td>
            </tr>
        @endif

        @if($order->pay_type == 3 )
            <tr class=" " style="margin-top: 5px!important;">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>

                <td class="total" colspan="3">
                    المدفوع : 0 ريال
                </td>

            </tr>
        @endif

        <tr class=" " style="margin-top: 5px!important;">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3"
                style="{{ $order->pay_type == 3 ? 'background-color:#f00;color:#fff' : 'background-color:#00f;color:#fff' }}">
                الاجمالي : {{ $order->amount_total .' ريال '}}
            </td>

        </tr>

        <tr class=" " style="margin-top: 5px!important;">
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

            <td class="total" colspan="3"
                style="{{ $order->pay_type == 3 ? 'background-color:#f00;color:#fff' : 'background-color:#00f;color:#fff' }}">
                المتبقي : {{ ($order->pay_type == 3 ? $order->amount_total : 0 ) .' ريال '}}
            </td>

        </tr>
    </table>
</div>
</body>
</html>
