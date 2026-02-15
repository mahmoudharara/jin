<table>
    <thead>
    <tr>
        <th>{{trans('panel.idNumber')}}</th>
        <th>{{trans('panel.coordinates')}} X</th>
        <th>{{trans('panel.coordinates')}} Y</th>
        <th>{{trans('panel.addressCoordinates')}}</th>
        <th>{{trans('panel.customerName2')}}</th>
        <th>{{trans('panel.mobile')}}</th>
        <th>{{trans('panel.nameAddress')}}</th>{{--
        <th>رقم العميل التسلسلي</th>--}}
        <th>{{trans('panel.collegeName')}}</th>
        <th>{{trans('panel.buildingNumber')}}</th>
        <th>{{trans('panel.apartmentNumber')}}</th>
        <th>{{trans('panel.floor')}}</th>
        <th>{{trans('panel.additionalDescription')}}</th>
        <th>{{trans('panel.deliverdDate')}}</th>
        <th>{{trans('panel.orderAmount')}}</th>
        <th>{{trans('panel.singleOrderValue')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($invoice as $item)
            <tr>
                <td>{{ $item->id  }}</td>
                <td>{{json_decode($item->data)->location->latitude }}</td>
                <td>{{json_decode($item->data)->location->longitude }}</td>
                <td>{{json_decode($item->data)->location->latitude.', '.json_decode($item->data)->location->longitude }}</td>
                <td>{{ (isset($item->customer_data->first_name) ? $item->customer_data->first_name: '').' '.(isset($item->customer_data->last_name) ? $item->customer_data->last_name : '') }}</td>
                <td>{{ isset($item->customer_data->mobile) ? $item->customer_data->mobile : ''}}</td>
                <td>{{ json_decode($item->data)->location->name }}</td>
                {{--<td>{{ $item->customer_id }}</td>--}}
                <td>{{ json_decode($item->data)->location->compound_name }}</td>
                <td>{{ json_decode($item->data)->location->building_number }}</td>
                <td>{{ json_decode($item->data)->location->apartment_number }}</td>
                <td>{{ json_decode($item->data)->location->floor_number }}</td>
                <td>{{ json_decode($item->data)->location->other_details }}</td>
{{--                <td>{{date('H:i',strtotime(json_decode($item->data)->time->time_from)).'-'.date('H:i',strtotime(json_decode($item->data)->time->time_to)) }}</td>--}}
                <td>
                    @if(isset(json_decode($item->data)->time->time_from))
                        {{ date('H:i',strtotime(json_decode($item->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($item->data)->time->time_to))}}
                    @endif
{{--                    {{date('H:i',strtotime(json_decode($item->data)->time->time_from)).'-'.date('H:i',strtotime(json_decode($item->data)->time->time_to)) }}--}}
                </td>
                <td>{{ $item->total_after }}</td>
                <td>{{ $item->payment  }} {{$item->payment == 1 ? trans('panel.cash')  : trans('panel.creditCard')}}</td>
            </tr>
    @endforeach
    {{--<tr>
        <td colspan="11">تقرير عناوين الزبائن من أجل التوصيل  {{ $date }} </td>
    </tr>
    <tr>
        <td>أوقات التوصيل</td>
        <td colspan="10">
            {{ $times }}
        </td>
    </tr>--}}
    </tbody>
</table>
