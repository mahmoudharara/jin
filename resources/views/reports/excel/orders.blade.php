<table>
    <thead>
    <tr>
{{--        <td colspan="4">{{trans('panel.orderReport')}}{{ $date }}</td>--}}
    </tr>
    <tr>
        <th>{{trans('panel.serialNumberOfTheOrder')}}</th>
        <th>{{trans('panel.customerName2')}}</th>
        <th>{{trans('panel.mobile')}}</th>
        <th>{{trans('panel.total')}}</th>
        <th>{{trans('panel.payType')}}</th>
        <th>{{trans('panel.order_date')}}</th>
        <th>{{trans('panel.order_time')}}</th>
        <th>{{trans('panel.delivery_address')}}</th>
        <th>{{trans('panel.location')}}</th>

    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>

            <td>{{ $order['id'] }}</td>
            <td>{{ $order['customer_name'] }}</td>
            <td>{{ $order['customer_mobile'] }}</td>
            <td>{{ $order['total'] }}</td>
            <td>{{ $order['payment'] }}</td>
            <td>{{ $order['order_date'] }}</td>
            <td>{{ $order['order_time'] ?? ''  }}</td>
            <td>{{ $order['delivery_address'] ?? ''  }}</td>
            <td>{{ $order['location'] ? $order['location']->locale_name : '' }}</td>


        </tr>
    @endforeach
    </tbody>
</table>

