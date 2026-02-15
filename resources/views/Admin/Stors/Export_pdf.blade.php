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
            border-bottom: 1px solid #c6c8ca;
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
<body>

<div class="table-responsive table-prod">
    <table class="table table-striped dataTable" style="border: 1px solid #9397a0;">
        <thead>
        <tr style="border-bottom: 1px solid #CCC">
{{--            <th scope="col">--}}
{{--                <div class="table-header">--}}
{{--                    #--}}
{{--                </div>--}}
{{--            </th>--}}
            <th scope="col">
                <div class="table-header">
                    {{ trans('panel.image') }}
                </div>
            </th>
            <th scope="col">
                <div class="table-header">
                    {{trans('panel.itemName')}}
                </div>
            </th>
            <th scope="col">
                <div class="table-header">
                    {{trans('panel.remindAmount')}}
                </div>
            </th>

            <th scope="col">
                <div class="table-header">
                    {{ trans('panel.unit') }}
                </div>
            </th>
            <th scope="col">
                <div class="table-header">
                    {{ trans('panel.Barcode') }}
                </div>
            </th>
            <th scope="col">
                <div class="table-header">
                    {{trans('panel.price')}}
                </div>
            </th>

            <th scope="col">
                <div class="table-header">
                    {{ trans('panel.StoreName') }}
                </div>
            </th>


        </tr>
        </thead>
        <tbody>

            @foreach($data as $row)
                <tr>
{{--                    <td style="width: 15%"></td>--}}
                    <td>
                        <div class="media align-items-center">
                            <figure style="height: 50px; display: inline-block; text-align: center">
                                <img style="height: 50px;  border: 1px solid #19C8E6; margin: 0 auto" src="{{ env('Upload_URL').$row->image }}" alt="{{ $row->name_ar }}">
                            </figure>
                        </div>
                    </td >
                    <td>{{ $row->name_ar }}</td>
                    <td>{{ $row->quantity }}</td>
                    <td>{{ $row->unit_name_ar }}</td>
                    <td>{{ $row->barcode }}</td>
                    <td>{{ isset($row->StoreItemTransactions[0]) ? $row->StoreItemTransactions[0]->price : 0.0 }}</td>
                    <td>{{ $locations->name_ar }}</td>

                </tr>

            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>


