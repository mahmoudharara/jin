<table>
    <thead>
    <tr>
{{--        <td colspan="4">{{trans('panel.orderReport')}}{{ $date }}</td>--}}
    </tr>
    <tr>
        <th>{{trans('panel.id')}}</th>
        <th>{{trans('panel.name')}}</th>
        <th>{{trans('panel.customerName2')}}</th>
        <th>{{trans('panel.order_id')}}</th>
        <th>{{trans('panel.amount')}}</th>
        <th>{{trans('panel.total_price')}}</th>


    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>

            <td>{{ $item['id'] }}</td>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['customer_name'] }}</td>
            <td>{{ $item['order_id'] }}</td>
            <td>{{ $item['quantity'] }}</td>
            <td>{{ $item['total_price'] }}</td>



        </tr>
    @endforeach
    </tbody>
</table>

