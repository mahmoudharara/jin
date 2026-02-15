<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>GET NEW - فاتورة </title>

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
            text-align: center;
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

        .invoice-box table tr.item td{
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
        body{
            direction: rtl;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: right;
        }
        /*.invoice-box table tr td:nth-child(2) {*/
        /*    text-align: left;*/
        /*}*/
        .mobile{
            direction: ltr;
        }
        .heading{
            text-align: center;
        }
        .total{

            font-size: 15px;
            font-weight: 700;
            background-color: #d7d7d7;
            padding: 20px;
            text-align: center;        }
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
</head>

<body>
<div class="invoice-box">
    <table cellpadding="0" cellspacing="0">
        <tr class="top">
            <td colspan="7">
                <table>
                    <tr>
                        <td class="title">
                            <img src="{{asset('logo.png')}}" style="width:45%; max-width:100px;">
                        </td>

                        <td>
                            فاتورة رقم # : {{$order->id }}<br>
                            تاريخ الطلب : {{get_date_from_timestamp($order->created_at)}}<br>
                            تاريخ التوصيل : {!! @$order->deliveryTime() !!}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr class="information">
            <td colspan="7">
                <table>
                    <tr>
                        <td>
                            اسم المنتج : {{$order_item->item->name}}<br>
                            @if ($order_item->color_id)
                                اللون :  {{$order_item->color_id ? $order_item->color->value : '---'}}<br>
                            @endif
                            @if ($order_item->size_id)
                                حجم :  {{$order_item->size_id ? $order_item->size->value : '---'}}<br>
                            @endif
                         العدد :  {{$order_item->amount}}<br>
                         السعر الاجمالي :  {{$order_item->total}}<br>

                        </td>

                        <td>
                            {{$order->user->name}}<br>
                            {{$order->country->name.'-'.$order->city->name}}<br>
                            {{$order->user->mobile}}<br>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                    <tr class="heading  "  >
                        <td>
                            اسم المنتج
                        </td>

                        <td>
                            العدد
                        </td>
                        <td>
                            السعر الافرادي
                        </td>

                        <td>
                            السعر الاجمالي
                        </td>

                    </tr   >
                    <tr class="item">
                        <td>

                            {{json_decode($order_item->json_data)->name  }}
                        </td>

                        <td>
                            {{$order_item->amount}}
                        </td>


                        <td>
                            @if($order_item->product_type == \App\ContactLenses::class && (($order_item->use == 6 ) ||($order_item->use == 7) ||($order_item->use == 1 && $order_item->sphere_degree != 0) ) )
                                <span class="kt-font-info">{{json_decode($order_item->json_data)->price_spheres}}</span>

                            @else
                                <span class="kt-font-info">{{json_decode($order_item->json_data)->price}}</span>

                            @endif

                        </td>


                        <td>
                            @if($order_item->product_type == \App\ContactLenses::class && (($order_item->use == 6 ) ||($order_item->use == 7) ||($order_item->use == 1 && $order_item->sphere_degree != 0) ) )
                                <span class="kt-font-info">{{json_decode($order_item->json_data)->price_spheres * $order_item->amount}}</span>

                            @else
                                <span class="kt-font-info">{{json_decode($order_item->json_data)->price *$order_item->amount}}</span>

                            @endif

                        </td>

                    </tr   >
                </table>
            </td>
            <td>

            </td>

        </tr>

        <tr>
            <td>
                @if($order_item->lens_id)
                    <table cellpadding="0" cellspacing="0">
                        <tr class="heading  ">
                            <td>

                                اسم العدسه
                            </td>

                            <td>
                                السعر
                            </td>

                        </tr>
                        <tr class="item">
                            <td>

                                {{json_decode($order_item->lesn_json_data)->name  }}
                            </td>

                            <td>
                                {{json_decode($order_item->lesn_json_data)->price}}
                            </td>

                        </tr>
                    </table>
                @endif
            </td>
            <td>
                <table cellpadding="0" cellspacing="0">
                    @if(count($order_item->orderItemLensAddition))
                        <tr class="heading  ">
                            <td>

                                اسم الاضافة
                            </td>

                            <td>
                                السعر
                            </td>

                        </tr>
                        @foreach($order_item->orderItemLensAddition as $addition)

                            <tr class="item">
                                <td>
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
            </td>

        </tr>














    </table>

    @if($order_item->prescription->id)
<label>الوصفة الطبية</label>
        <table class="table table-bordered table_prescription"
               style="
    direction: ltr;">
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
                <td>{{$order_item->prescription->sphere_R}}</td>
                <td>{{$order_item->prescription->cylinder_R}}</td>
                <td>{{$order_item->prescription->axis_R}}</td>
                <td>{{$order_item->prescription->add_R}}</td>
            </tr>
            <tr>
                <td class="bg-color">Left</td>
                <td>{{$order_item->prescription->sphere_L}}</td>
                <td>{{$order_item->prescription->cylinder_L}}</td>
                <td>{{$order_item->prescription->axis_L}}</td>
                <td>{{$order_item->prescription->add_L}}</td>
            </tr>
            <tr>
                <td class="bg-color">IPD</td>
                <td>
                        <span class="d-flex align-items-center justify-content-center">
                            <span></span>
                            <span class="px-1">{{$order_item->prescription->DBTPR}}/{{$order_item->prescription->DBTPL}}</span>
                            <span></span>
                        </span>
                </td>
                <td colspan="2"
                    class="text-name_prescription">{{$order_item->prescription->name}}</td>
            </tr>
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
