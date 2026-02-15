<table>
    <thead>
    <tr>
        <td colspan="5">{{trans('panel.individualOrderReport')}} {{ $date }}</td>
    </tr>
    <tr>
        <th>{{trans('panel.singleOrderSerialNumber')}}</th>
        <th>{{trans('panel.serialNumberOfTheOrder')}}</th>
        <th>{{trans('panel.itemName')}}</th>
        <th>{{trans('panel.unit')}}</th>
{{--        <th>{{trans('panel.theSerialNumberOfTheItem')}}</th>--}}
        <th>{{trans('panel.amount')}}</th>
        <th>{{trans('panel.UnitPrice')}}</th>
        <th>{{trans('panel.singleOrderValue')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)

        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->order_id }}</td>
            <td>{{ $order['Items']['name_ar'] }}</td>
            <td>{{ $order['Items']['unit_name_ar'] }}</td>
{{--            <td>{{ $order->item_id }}</td>--}}
            <td>{{ $order->quantity }}</td>
            <td>{{$order->total_price/$order->quantity }}</td>
            <td>{{ $order->total_price }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

