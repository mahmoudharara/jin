<table>
    <thead>
    <tr>
{{--        <td colspan="4">{{trans('panel.orderReport')}}{{ $date }}</td>--}}
    </tr>
    <tr>
        <th>{{trans('panel.id')}}</th>
        <th>{{trans('panel.item_name')}}</th>
        <th>{{trans('panel.amount')}}</th>
        <th>{{trans('panel.price')}}</th>


    </tr>
    </thead>
    <tbody>
    @foreach($purchases as $purchase)
        <tr>

            <td>{{ $purchase['id'] }}</td>
            <td>{{ $purchase['item_name'] }}</td>
            <td>{{ $purchase['amount'] }}</td>
            <td>{{ $purchase['price'] }}</td>

        </tr>
    @endforeach
    </tbody>
</table>

