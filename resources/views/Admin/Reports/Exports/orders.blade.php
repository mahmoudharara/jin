<table>
    <thead>
    <tr>
        <td colspan="4">{{trans('panel.orderReport')}}{{ $date }}</td>
    </tr>
    <tr>
        <th>{{trans('panel.serialNumberOfTheOrder')}}</th>
        <th>{{trans('panel.serialNumberForCustomer')}}</th>
        <th>{{trans('panel.customerName2')}}</th>
        <th>{{trans('panel.mobile')}}</th>
        <th>{{trans('panel.deliveryDate')}}</th>
        <th>{{trans('panel.deliverdDate')}}</th>
        <th>{{trans('panel.theValue')}}</th>
        <th>{{trans('panel.payType')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->customer_id }}</td>
            <td>{{ $order->customer_data['first_name'].' '.$order->customer_data['last_name'] }}</td>
            <td>{{ $order->customer_data['mobile'] }}</td>
            <td>{{ $order->order_date }}</td>
            <td>
{{--                {{ date('H:i',strtotime(json_decode($order->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($order->data)->time->time_to))}}--}}
                @if(isset(json_decode($order->data)->time->time_from))
                    {{ date('H:i',strtotime(json_decode($order->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($order->data)->time->time_to))}}
                @endif

            </td>
            <td>{{ $order->total }}</td>
            <td>{{ $order->payment == 1 ? trans('panel.cash') :trans('panel.creditCard') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

