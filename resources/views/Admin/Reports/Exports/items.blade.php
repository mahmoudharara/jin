<table>
    <thead>
    <tr>
        <td colspan="4">{{trans('panel.productsReport')}}</td>
    </tr>
    <tr>
        <th>{{trans('panel.idNumber')}}</th>
        <th>{{trans('panel.nameArabic')}}</th>
        <th>{{trans('panel.nameTurkish')}}</th>
        <th>{{trans('panel.UnitPLanguage')}}</th>
        <th>{{trans('panel.UnitSPLanguage')}} </th>
{{--        <th>{{trans('panel.serialNumberForUnit')}}</th>--}}
        <th>{{trans('panel.type')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name_ar }}</td>
            <td>{{ $item->name_tr }}</td>
            <td>{{ $item->unit_name_ar }}</td>
            <td>{{ $item->unit_name_tr }}</td>
{{--            <td>{{ $item->unit_id }}</td>--}}
            <td>
                @if($item->category_id == 1)
                    {{trans('panel.vegetables')}}
                @elseif($item->category_id == 2)
                    {{trans('panel.fruits')}}
                @else
                    {{$item->category->name_ar}}
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
