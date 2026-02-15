<table>
    <thead>
    <tr>
        <td colspan="4"> {{trans('panel.reportPublicBuy')}} {{ $date }} </td>
    </tr>
    <tr>
        <td colspan="3">{{trans('panel.total')}} </td>
        <td>{{ $orderTotal }}</td>
    </tr>
    <tr>
        <th>{{trans('panel.idNumber')}} </th>
        <th>{{trans('panel.item')}} </th>
        <th>{{trans('panel.unit')}}</th>
        <th>{{trans('panel.totalAmountOrder')}}</th>
        <th>
            {{trans('panel.salesValueDaily')}}
        </th>
    </tr>
    </thead>
    <tbody>
    @foreach($invoice as $item)
        @if($item->total_quantity != null)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name_ar }}</td>
            <td>{{ $item->u_name }}</td>
            <td>{{ $item->total_quantity }}</td>
            <td >
                {{ ($item->total_quantity * $item->total_price) }}
            </td>
        </tr>
        @endif
    @endforeach
    </tbody>
</table>
