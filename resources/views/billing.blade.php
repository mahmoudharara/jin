<!doctype html>
<html>
<head>
    <meta name="viewport" content="width=device-width"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>pazar</title>
    <link href="main.css" media="all" rel="stylesheet" type="text/css"/>
    <style>
        /* -------------------------------------
        GLOBAL RESETS
    ------------------------------------- */
        img {
            border: none;
            -ms-interpolation-mode: bicubic;
            max-width: 100%;
        }

        .img-block {
            display: block;
        }

        body {
            font-family: sans-serif;
            -webkit-font-smoothing: antialiased;
            font-size: 14px;
            line-height: 1.4;
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }

        table {
            border-collapse: separate;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            width: 110%;
            /*width: 100%;*/
            margin-left: -5px;
            /*margin-top: -10px*/
        }

        table td {
            font-family: sans-serif;
            font-size: 14px;
            vertical-align: top;

            font-weight: bold;
        }

        /* -------------------------------------
            BODY & CONTAINER
        ------------------------------------- */
        body {
            background-color: #f6f6f6;
            margin: 0;
            padding: 0;
        }

        .body {
            background-color: #f6f6f6;
            width: 100%;
        }

        /* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
        .container {
            Margin: 0 auto !important;
            /* makes it centered */
            max-width: 580px;
            padding: 10px;
            width: auto !important;
            width: 580px;
        }

        /* This should also be a block element, so that it will fill 100% of the .container */
        .content {
            box-sizing: border-box;
            display: block;
            Margin: 0 auto;
            max-width: 580px;
            padding: 10px;
        }

        /* -------------------------------------
            HEADER, FOOTER, MAIN
        ------------------------------------- */
        .main {
            background: #fff;
            border-radius: 3px;
            width: 100%;
        }

        .wrapper {
            box-sizing: border-box;
            padding: 20px;
            padding-top:0px
        }

        .content-block {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .flush-top {
            margin-top: 0;
            padding-top: 0;
        }

        .flush-bottom {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .header {
            margin-bottom: 20px;
            Margin-top: 10px;
            width: 100%;
        }

        .header > table {
            min-width: 100%;
        }

        .footer {
            clear: both;
            padding-top: 10px;
            text-align: center;
            width: 100%;
        }

        .footer td,
        .footer p,
        .footer span,
        .footer a {
            color: #999999;
            font-size: 12px;
            text-align: center;
        }

        /* -------------------------------------
            HIGHLIGHT SECTION
        ------------------------------------- */
        .section-callout {
            background-color: #1abc9c;
            color: #ffffff;
        }

        .section-callout h1,
        .section-callout h2,
        .section-callout h3,
        .section-callout h4,
        .section-callout p,
        .section-callout li,
        .section-callout td {
            color: #ffffff;
        }

        .section-callout-subtle {
            background-color: #f7f7f7;
            border-bottom: 1px solid #e9e9e9;
            border-top: 1px solid #e9e9e9;
        }

        /* -------------------------------------
            GRID
            Assume the grid is a 6 column grid.
            Therefore if you want 2 columns, each 50% in width, both columns would be span-3.
            Note that due to inline-block these elements must start/stop beside each other
            i.e. no line breaks or spaces
        ------------------------------------- */
        .span-2,
        .span-3 {
            display: inline-block;
            Margin-bottom: 40px;
            vertical-align: top;
            width: 100%;
        }

        .span-2 > table,
        .span-3 > table {
            padding-left: 20px;
            padding-right: 20px;
        }

        .span-3 {
            max-width: 278px;
        }

        .span-3 > table {
            max-width: 278px;
        }

        .span-2 {
            max-width: 184px;
        }

        .span-2 > table {
            max-width: 184px;
        }

        /* -------------------------------------
            RESPONSIVE AND MOBILE FRIENDLY STYLES
        ------------------------------------- */
        @media only screen and (max-width: 620px) {
            .span-2,
            .span-3 {
                max-width: none !important;
                width: 100% !important;
            }

            .span-2 > table,
            .span-3 > table {
                max-width: 100% !important;
                width: 100% !important;
            }
        }

        /* -------------------------------------
            TYPOGRAPHY
        ------------------------------------- */
        h1,
        h2,
        h3,
        h4 {
            color: #000000;
            font-family: sans-serif;
            font-weight: 400;
            line-height: 0.4;
            margin: 0;
            Margin-bottom: 30px;
            direction: rtl
        }

        h1 {
            font-size: 35px;
            font-weight: 300;
            text-align: center;
            text-transform: capitalize;
        }

        h2 {
            font-size: 28px;
            Margin-bottom: 15px;
        }

        h3 {
            font-size: 21px;
        }

        h4 {
            font-size: 14px;
            font-weight: 500;
        }

        p,
        ul,
        ol {
            font-family: sans-serif;
            font-size: 14px;
            font-weight: normal;
            Margin: 0;
            Margin-bottom: 15px;
        }

        p li,
        ul li,
        ol li {
            list-style-position: outside;
            Margin-left: 15px;
            padding: 0;
            text-indent: 0;
        }

        ul,
        ol {
            Margin-left: 5px;
            padding: 0;
            text-indent: 0;
        }

        a {
            color: #3498db;
            text-decoration: underline;
        }

        /* -------------------------------------
            BUTTONS
        ------------------------------------- */
        .btn {
            box-sizing: border-box;
            min-width: 100% !important;
            width: 100%;
        }

        .btn > tbody > tr > td {
            padding-bottom: 15px;
        }

        .btn table {
            width: auto;
        }

        .btn table td {
            background-color: #ffffff;
            border-radius: 5px;
            text-align: center;
        }

        .btn a {
            background-color: #ffffff;
            border: solid 1px #3498db;
            border-radius: 5px;
            box-sizing: border-box;
            color: #3498db;
            cursor: pointer;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            padding: 12px 25px;
            text-decoration: none;
            text-transform: capitalize;
        }

        .btn-primary table td {
            background-color: #3498db;
        }

        .btn-primary a {
            background-color: #3498db;
            border-color: #3498db;
            color: #ffffff;
        }

        @media all {
            .btn-primary table td:hover {
                background-color: #34495e !important;
            }

            .btn-primary a:hover {
                background-color: #34495e !important;
                border-color: #34495e !important;
            }
        }

        .btn-secondary table td {
            background-color: transparent;
        }

        .btn-secondary a {
            background-color: transparent;
            border-color: #3498db;
            border-width: 2px;
            color: #3498db;
        }

        @media all {
            .btn-secondary a:hover {
                border-color: #34495e !important;
                color: #34495e !important;
            }
        }

        .btn-tertiary table td {
            background-color: transparent;
        }

        .btn-tertiary a {
            background-color: transparent;
            border-color: #ffffff;
            border-width: 2px;
            color: #ffffff;
        }

        /* -------------------------------------
            ALERTS
        ------------------------------------- */
        .alert {
            min-width: 100%;
        }

        .alert td {
            border-radius: 3px 3px 0 0;
            color: #ffffff;
            font-size: 16px;
            font-weight: 500;
            padding: 20px;
            text-align: center;
        }

        .alert a {
            color: #ffffff;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }

        .alert.alert-warning td {
            background-color: #f39c12;
        }

        .alert.alert-danger td {
            background-color: #c0392b;
        }

        .alert.alert-success td {
            background-color: #27ae60;
        }

        /* -------------------------------------
            RECEIPT
        ------------------------------------- */
        .receipt {
            Margin-bottom: 20px;
            width: 100%;
        }

        .receipt td {
            border-bottom: 1px solid #eee;
            margin: 0;
            padding: 5px;
        }

        .receipt td.receipt-figure {
            text-align: right;
        }

        .receipt .receipt-subtle {
            color: #aaa;
        }

        .receipt .receipt-bold td {
            /*border-bottom: 1px solid #333;*/
            border-top: 1px solid #000;
            font-size: 18px;
            font-weight: 600;
        }

        .receipt-container {
            width: 95%;
        }

        /* -------------------------------------
            FEATURES
        ------------------------------------- */
        .article .article-thumbnail {
            padding-bottom: 5px;
        }

        .article .article-title {
            font-size: 18.2px;
            font-weight: 800;
            line-height: 1.4em;
            padding-bottom: 5px;
        }

        .article .article-title a {
            color: #000000;
            font-size: 18.2px;
            font-weight: 800;
            line-height: 1.4em;
            text-decoration: none;
        }

        /* -------------------------------------
            SOCIAL SHARING
        ------------------------------------- */
        .social-sharing {
            Margin: 0 auto;
            text-align: center;
            width: auto;
        }

        .social-sharing-icon {
            height: 44px;
            Margin: 0 2px;
        }

        .social-sharing-url {
            Margin: 0 auto 20px;
            width: 100%;
        }

        .social-sharing-url td {
            background: rgba(255, 255, 255, 0.2);
            border: 2px dashed #ffffff;
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            padding: 10px;
            text-align: center;
        }

        .social-sharing-url-container {
            width: 300px;
        }

        /* -------------------------------------
            OTHER STYLES THAT MIGHT BE USEFUL
        ------------------------------------- */
        .last {
            margin-bottom: 0;
        }

        .first {
            margin-top: 0;
        }

        .align-center {
            text-align: center;
        }

        .align-right {
            text-align: right;
        }

        .align-left {
            text-align: left;
        }

        .clear {
            clear: both;
        }

        .mt0 {
            margin-top: 0;
        }

        .mb0 {
            margin-bottom: 0;
        }

        .preheader {
            color: transparent;
            display: none;
            height: 0;
            max-height: 0;
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            mso-hide: all;
            visibility: hidden;
            width: 0;
        }

        .powered-by a {
            text-decoration: none;
        }

        hr {
            border: 0;
            border-bottom: 1px solid #f6f6f6;
            Margin: 20px 0;
        }

        /* -------------------------------------
            RESPONSIVE AND MOBILE FRIENDLY STYLES
        ------------------------------------- */
        @media only screen and (max-width: 620px) {
            h1 {
                font-size: 28px !important;
                margin-bottom: 10px !important;
            }

            h2 {
                font-size: 22px !important;
                margin-bottom: 10px !important;
            }

            h3 {
                font-size: 16px !important;
                margin-bottom: 10px !important;
            }

            p,
            ul,
            ol,
            td,
            span,
            a {
                font-size: 16px !important;
            }

            .wrapper,
            .article {
                padding: 10px !important;
            }

            .content {
                padding: 0 !important;
            }

            .container {
                padding: 0 !important;
                width: 100% !important;
            }

            .header {
                margin-bottom: 10px !important;
            }

            .main {
                border-left-width: 0 !important;
                border-radius: 0 !important;
                border-right-width: 0 !important;
            }

            .btn table {
                width: 100% !important;
            }

            .btn a {
                width: 100% !important;
            }

            .img-responsive {
                height: auto !important;
                max-width: 100% !important;
                width: auto !important;
            }

            .alert td {
                border-radius: 0 !important;
                padding: 10px !important;
            }

            .receipt {
                width: 100% !important;
            }
        }


        .receipt th {
            background: #000000;
        }

        .receipt th {
            border: 1px solid #000000;
            padding: 8px;
        }

        .receipt td {
            border: 1px solid #000000;
            /*padding: 8px;*/
        }

        .receipt tr:nth-child(even) {
            background: #818284;
        }


        /* -------------------------------------
            PRESERVE THESE STYLES IN THE HEAD
        ------------------------------------- */
        @media all {
            .ExternalClass {
                width: 100%;
            }

            .ExternalClass,
            .ExternalClass p,
            .ExternalClass span,
            .ExternalClass font,
            .ExternalClass td,
            .ExternalClass div {
                line-height: 100%;
            }

            .apple-link a {
                color: inherit !important;
                font-family: inherit !important;
                font-size: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
                text-decoration: none !important;
            }
        }

        hr {
            display: block;
            margin-top: 0.5em;
            margin-bottom: 0.5em;
            margin-left: auto;
            margin-right: auto;
            border-style: inset;
            border-width: 1px;
        }
    </style>
    <!--[if gte mso 9]>
    <xml>
        <o:OfficeDocumentSettings>
            <o:AllowPNG/>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->
    <!--
 _     _             _                      _ _   _
| |   | |           | |                    (_) | (_)
| |__ | |_ _ __ ___ | | ___ _ __ ___   __ _ _| |  _  ___
| '_ \| __| '_ ` _ \| |/ _ \ '_ ` _ \ / _` | | | | |/ _ \
| | | | |_| | | | | | |  __/ | | | | | (_| | | |_| | (_) |
|_| |_|\__|_| |_| |_|_|\___|_| |_| |_|\__,_|_|_(_)_|\___/

-->
</head>
<body class="">
<table border="0" cellpadding="0" cellspacing="0" class="body">
    <tr>
        <td>&nbsp;</td>
        <td class="container">
            <div class="content">

                <!-- START CENTERED WHITE CONTAINER -->

                <!-- START HEADER -->
            {{--                <div class="header">--}}
            {{--                    <table border="0" cellpadding="0" cellspacing="0">--}}
            {{--                        <tr>--}}
            {{--                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top"><img--}}
            {{--                                    class="img-responsive"--}}
            {{--                                    style="border: none; max-width: 100%; display: block; margin-left: auto; margin-right: auto;"--}}
            {{--                                    src="{{asset('logo.png')}}" alt="محطة الاغا للبترول" width="200"--}}
            {{--                                /></td>--}}
            {{--                        </tr>--}}
            {{--                    </table>--}}
            {{--                </div>--}}

            <!-- END HEADER -->
                <table border="0" cellpadding="0" cellspacing="0" class="main">

                    <!-- START MAIN CONTENT AREA -->
                    <tr>
                        <td class="wrapper">
                            <table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"
                                        valign="top"><img
                                            class="img-responsive"
                                            style="border: none; max-width: 100%; display: block; margin-left: auto; margin-right: auto;"
                                            src="{{ env('Upload_URL').$logo_print }}" alt="بازار " width="200"
                                        /></td>
                                </tr>
                                <tr>
                                    <td>

                                        <h4 class="align-center" style=" font-weight: bold;">رقم الطلب </h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td>

                                        <h1 class="align-center" style=" font-weight: bold;">{{$data->id}} </h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td>

                                        <h2 class="align-center">{{$data->order_date}} </h1>
                                    </td>
                                </tr>

                                <tr>
                                    <td>

                                        <h3 style="font-weight: bold">الاسم
                                            : {{$data->customer_data['first_name'].' '.$data->customer_data['last_name']}} </h3>
{{--                                        <h4 style="font-weight: bold">رقم الجوال--}}
{{--                                            :{{$data->customer_data['mobile']}} </h4>--}}
                                        {{--                                        <h4>تاريخ الطلبية :{{$data->order_date }} </h4>--}}
                                        <hr>
                                        <table border="0" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td>&nbsp;</td>
                                                <td class="receipt-container">
                                                    <table class="receipt" border="0" cellpadding="0" cellspacing="0">
                                                        {{--                                                        <tr class="receipt-subtle">--}}
                                                        {{--                                                            <td colspan="2" class="align-center">--}}
                                                        {{--                                                              <span>{{$data->order_date }}</span>--}}
                                                        {{--                                                                <span> 9- 10</span>--}}
                                                        {{--                                                            </td>--}}
                                                        {{--                                                        </tr>--}}
                                                        <tr></tr>
                                                        <tr>
                                                            <td>السعر الكلي</td>
                                                            <td>سعر الوحدة</td>
                                                            <td>الكمية</td>
                                                            <td width="200" class="receipt-figure">اسم الصنف</td>
                                                        </tr>

                                                        @foreach ($data->Items_data as $val)
                                                            <tr>
                                                                <td  style="text-align:center ;padding-top: 20px ;font-size: 15px" >
                                                                    @if ($val->is_gift == 1)
                                                                        هدية
                                                                     @else
                                                                        {{ $val['total_price'] }}
                                                                    @endif
                                                                    </td>
                                                                <td  style="text-align:center ;  padding-top: 20px ;font-size: 15px">   @if ($val['quantity'] != 0)
                                                                        {{ $val['total_price'] / $val['quantity'] }}
                                                                    @endif</td>
                                                                <td  style="text-align:center ; padding-top: 20px ;font-size: 15px"> <div>{{ $val['quantity'] }} </div></td>
                                                                <td  class="receipt-figure" style="font-size: 20px">  <div style="direction: rtl">{{ json_decode($val['data'])->name_ar }}</div> <div style="direction: rtl">({{json_decode($val['data'])->unit_name_ar}}) </div>  </td>
                                                            </tr>
                                                        @endforeach
                                                        <tr class=" ">
                                                            <td colspan="2"  align="center"  style="font-size: 25px">{{ $data->total + $data->discount}}</td>
                                                            <td class="" align="center"  colspan="2" style="font-size: 18px">اجمالي الطلبية </td>
                                                        </tr>

                                                        <tr class=" ">
                                                            <td colspan="2" align="center" style="font-size: 25px">{{ $data->delivery_price }}</td>
                                                            <td class=" " align="center" colspan="2" style="font-size: 18px">
                                                                سعر التوصيل
                                                            </td>
                                                        </tr>
                                                        @if ($data->discount != 0)
                                                            <tr class=" ">
                                                                <td colspan="2" align="center" style="font-size: 25px">{{ -$data->discount }}</td>
                                                                <td class=" " align="center" colspan="2" style="font-size: 18px">
                                                                    كوبون الخصم
                                                                </td>
                                                            </tr>
                                                        @endif



                                                        <tr class="receipt-bold">
                                                            {{--                                                            <td>{{ $data->total +($data->total*.08) }}</td>--}}
                                                            <td colspan="2"  align="center"  style="font-size: 25px" >{{ $data->total + $data->delivery_price }}</td>
                                                            <td class=" "  align="center" colspan="2" style="font-size: 25px">المبلغ الكلي</td>
                                                        </tr>

                                                    </table>
                                                </td>
                                                <td>&nbsp;</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    <!-- END MAIN CONTENT AREA -->
                </table>


                <!-- END CENTERED WHITE CONTAINER --></div>
        </td>
        <td>&nbsp;</td>
    </tr>
</table>
</body>
</html>
