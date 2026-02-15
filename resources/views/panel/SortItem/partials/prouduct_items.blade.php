@foreach($items  as $item)
    @if($item->item)
    <span   class="kt-notification__item product-item" data-id="{{$item->id}}">
                                                <div class="kt-notification__item-icon">
{{--                                                     <img src="{{env('Upload_URL').$category->p_image}}" alt=" " width="50">--}}
                                                </div>
                                                <div class="kt-notification__item-details">
                                                    <div class="kt-notification__item-title">
                   {{$item->item->name_ar}}
                                                    </div>

                                                </div>
                                            </span>
    @endif
    @endforeach


