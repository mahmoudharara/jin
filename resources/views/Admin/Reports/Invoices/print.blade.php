<html>
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Pazar index - Control Panel</title>
    <style>
        html, body {
            font-family:  sans-serif;

            direction: rtl !important;
        }

        .table-prod td {
            color: #076575;
            text-align: center;
            padding: 8px;
        }
        table{
            width: 100%;
        }

        .media .media-body,
        .media figure{
            float: right;
        }

        .table-prod th{
            border-bottom: 1px solid #CCC
        }
    </style>
</head>
<body onload="window.print()">
<div class="tab-pane fade show active mt-5" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
    <div class="table-responsive table-prod">
        <table class="table table-striped dataTable table1" cellspacing="10">
            <thead>
            {{--<tr>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.idNumber')}}
                    </div>
                </th>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.item')}}
                    </div>
                </th>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.unit')}}
                    </div>
                </th>

                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.totalQuantity')}}
                    </div>
                </th>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.price')}}
                    </div>
                </th>

            </tr>--}}
            <tr>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.idNumber')}}
                    </div>
                </th>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.item')}}
                    </div>
                </th>
                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.unit')}}
                    </div>
                </th>

                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.totalQuantity')}}
                    </div>
                </th>

                <th scope="col">
                    <div class="table-header">
                        {{trans('panel.salesValueDaily')}}
                    </div>
                </th>

            </tr>
            </thead>
            <tbody>
            @if(empty($data))
                <tr class="text-center"><td colspan="6">   {{trans('panel.noDataToShow')}}</td></tr>
            @else
                @foreach($data as $item)
                    @if($item->total_quantity != null)
                        <tr id="{{ $item->id }}">
                            <td class="text-center">
                                {{ $item->id }}
                            </td>
                            <td class="text-center">
                                {{ $item->name_ar }}
                            </td>

                            <td class="text-center">
                                {{ $item->u_name }}
                            </td>

                            <td class="text-center">
                                {{ $item->total_quantity }}
                            </td>
                            <td class="text-center">
                                {{ (/*$item->total_quantity **/ $item->total_price) }}
                            </td>
                        </tr>


                    @endif
                @endforeach
                <tr>
                    <td colspan="2" class="text-center">   {{trans('panel.TotalDelivery')}}</td>
                    <td colspan="2" class="text-right">{{ number_format(floatval($orderTotal),2,'.','') }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">   {{trans('panel.TotalDelivery')}}</td>
                    <td colspan="2" class="text-right">{{ number_format(floatval($DeliveryTotal),2,'.','') }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">   {{trans('panel.total')}}</td>
                    <td colspan="2" class="text-right">{{ number_format(floatval($orderTotal + $DeliveryTotal),2,'.','') }}</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
</body>
</html>


