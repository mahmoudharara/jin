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
    <body>
        <div>
            <p>
                <span>   {{trans('panel.name')}}:</span>
                <span> {{$data->customer_data['first_name'].' '.$data->customer_data['last_name']}}</span>
                &nbsp;
                &nbsp;
                <span> {{trans('panel.mobile')}}:</span>
                <span> {{$data->customer_data['mobile']}}</span>
            </p>
            <p>
                <span>{{trans('panel.orderDate')}}:</span>
                <span> {{$data->order_date }}</span>
                &nbsp;
                &nbsp;
                <span>{{trans('panel.deliverdDate')}}:</span>
                <span> {{ date('H:i',strtotime(json_decode($data->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($data->data)->time->time_to))}}</span>
            </p>

            <p>
                <span>{{trans('panel.address')}}:</span>
                <span> {{json_decode($data->data)->location->name}}</span>
            </p>
            <p>
                <span>{{trans('panel.totalAmount')}}:</span>
                <span> {{ $data->total }}</span>
            </p>
        </div>
        <div class="table-responsive table-prod">
            <table class="table table-striped dataTable" style="border: 1px solid #9397a0;">
                <thead>
                <tr style="border-bottom: 1px solid #CCC">
                    <th class="text-center" scope="col">#</th>
                    <th scope="col">
                        <div class="table-header">
                            {{trans('panel.productName')}}
                        </div>
                    </th>
                    <th scope="col">
                        <div class="table-header">
                            {{trans('panel.amount')}}
                        </div>
                    </th>
                    <th scope="col">
                        <div class="table-header">
                            {{trans('panel.price')}}
                        </div>
                    </th>
                    <th scope="col">
                        <div class="table-header">
                            {{trans('panel.totalPrice')}}
                        </div>
                    </th>
                </tr>
                </thead>
                <tbody>
                <?php $i=1; ?>
                @foreach ($data->Items_data as $val)
                    <tr>
                        <td class="text-center">
                            {{($i++)}}
                        </td>

                        <td>
                            <div class="media align-items-center">
                                <figure style="height: 50px; display: inline-block; text-align: center">
                                    <img style="height: 50px;  border: 1px solid #19C8E6; margin: 0 auto" src="{{ env('Upload_URL').json_decode($val['data'])->image }}" alt="{{ json_decode($val['data'])->name_ar }}"> 
                                </figure>
                                <span class="mt-0" style="font-size: 18px;">{{ json_decode($val['data'])->name_ar }}</span>
                            </div>
                        </td >
                        <td class="text-center">
                            {{ $val['quantity'] }}
                        </td>
                        <td class="text-center">
                            {{ $val['total_price'] / $val['quantity'] }}
                        </td>
                        <td class="text-center">
                            {{ $val['total_price'] }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </body>
</html>


