<table>
    <thead>
    <tr>
        <td colspan="4">{{trans('panel.productsReport')}}</td>
    </tr>
    <tr>
        <th>id</th>
        <th>name-ar</th>
        <th>name-en</th>
        <th>barcode</th>
        <th>price</th>
        <th>discount_price</th>
        <th>price-in-Beirut</th>
        <th>discount_price-in-Beirut</th>
        <th>store-Beirut</th>
        <th>categories</th>

    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
{{--        {{dd($item)}}--}}

@if($item)
        <tr >
            <td style="    padding: 23px;
 ">{{ $item['id'] }}</td>
            <td  style="    padding: 23px;
 ">{{ $item['name_ar']}}</td>
            <td  style="    padding: 23px; ">{{ $item['name_en']??''}}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['barcode'] }}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['price'] }}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['discount_price'] }}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['price_58'] }}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['discount_price_58'] }}</td>
            <td style="text-align: center ;  padding: 23px">{{ $item['store'] }}</td>
{{--            <td style="text-align: center ;  padding: 23px">{{ $item['categories'] }}</td>--}}


        </tr>
        @endif
    @endforeach
    </tbody>
</table>
