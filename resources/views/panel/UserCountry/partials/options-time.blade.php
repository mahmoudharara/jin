@foreach($items['works_time'] as $item)
    <option value="{{$item->time_data->id}}"> {{date('H:i', strtotime($item->time_data->time_from))}}
        -  {{date('H:i', strtotime($item->time_data->time_to))}} </option>

    @endforeach

