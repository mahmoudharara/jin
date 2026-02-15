<table>
    <thead>
    <tr>
        <td colspan="4">{{trans('panel.unitsReport')}}</td>
    </tr>
    <tr>
        <th>{{trans('panel.idNumber')}}</th>
        <th>{{trans('panel.nameArabic')}}</th>
        <th>{{trans('panel.nameTurkish')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($units as $unit)
        <tr>
            <td>{{ $unit->id }}</td>
            <td>{{ $unit->name_ar }}</td>
            <td>{{ $unit->name_tr }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
