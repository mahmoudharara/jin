@foreach($items  as $item)
    <span   class="kt-notification__item item-sub_category" data-id="{{$item->id}}">
                                                <div class="kt-notification__item-icon">
{{--                                                     <img src="{{env('Upload_URL').$category->p_image}}" alt=" " width="50">--}}
                                                </div>
                                                <div class="kt-notification__item-details">
                                                    <div class="kt-notification__item-title">
                                                  {{$item->name_ar}}
                                                    </div>

                                                </div>
                                            </span>
    @endforeach


