<table>
    <thead>
    <tr>
{{--        <td colspan="4">{{trans('panel.orderReport')}}{{ $date }}</td>--}}
    </tr>
    <tr>
        <th>{{trans('panel.id')}}</th>
        <th>{{trans('panel.first_name')}}</th>
        <th>{{trans('panel.last_name')}}</th>
        <th>{{trans('panel.mobile')}}</th>
        <th>{{trans('panel.version_name')}}</th>
        <th>{{trans('panel.order_count')}}</th>


    </tr>
    </thead>
    <tbody>
    @foreach($customers as $customer)
        <tr>
            <td>{{ $customer['id'] }}</td>
            <td>{{ $customer['first_name'] }}</td>
            <td>{{ $customer['last_name'] }}</td>
            <td>{{ $customer['mobile'] }}</td>
            <td>{{ $customer['version_name'] }}</td>
            <td>{{ $customer['order_count'] }}</td>



        </tr>
    @endforeach
    </tbody>
</table>

