<table>
    <thead>
    <tr>
        <td colspan="4">{{trans('panel.productsReport')}}</td>
    </tr>
    <tr>
        <th>{{trans('panel.idNumber')}}</th>
        <th>{{trans('panel.nameArabic')}}</th>
        <th>{{trans('panel.nameTurkish')}}</th>
        <th>{{trans('panel.barcode')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name_ar }}</td>
            <td>{{ $item->name_tr }}</td>
            <td> {{ $item->barcode }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
