@extends('layouts.new_layout_admin')

@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.updateArea')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('system.locations.update',$data->id)}}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @if(count($errors) > 0 )
                            <div class='alert alert-danger'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                <ol>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.nameArabic')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="name_ar"
                                                   value="{{$data->name_ar}}" aria-describedby="nameHelp"
                                                   placeholder="الإسم بالعربية">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.nameTurkish')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="name_tr"
                                                   value="{{$data->name_tr}}" aria-describedby="nameHelp"
                                                   placeholder="الإسم بالتركية">
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="close_time">{{trans('panel.CloseTime')}}</label>
                                            <input type="text" class="form-control" id="close_time" name="close_time"
                                                   value="{{$data->close_time}}" aria-describedby="nameHelp"
                                                   placeholder="{{trans('panel.CloseTime')}}">
                                        </div>
                                    </div>
                                </div>
                                <h5> أسعار التوصيل</h5><br>
                                <div id="dynamic_field">
                                    <div class="row">

                                    <div class="col-2">
                                        <div class="form-group">
                                            <label for="TypeStatus">الحالة</label>
                                            <input type="text" class="form-control" id="TypeStatus" name="status_price[]"
                                                   value="الافتراضي"  readonly aria-describedby="nameHelp"
                                                   placeholder="الحالة ">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="delivery_price">سعر التوصيل</label>
                                            <input type="text" class="form-control" id="delivery_price" name="delivery_prices[]"
                                                   value="{{$data->delivery_price}}" aria-describedby="nameHelp"
                                                   placeholder="سعر التوصيل ">
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="delivery_price_after">السعر بعد الخصم </label>
                                            <input type="text" class="form-control" id="delivery_price_after" name="delivery_prices_after[]"
                                                   value="{{$data->delivery_price_after}}" aria-describedby="nameHelp"
                                                   placeholder="السعر بعد الخصم">
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label for="delivery_price_after">العملية</label>
                                            <button type="button" name="add" id="add" class="btn btn-success">إضافة</button>
                                        </div>
                                    </div>

                                </div>
                                    @if(!empty($data->json_prices))
                                        @php $i = 0; @endphp
                                        @foreach(json_decode($data->json_prices) as $price)
                                            <div class="row" id="row_{{(($i++))}}">
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <label for="TypeStatus">الحالة</label>
                                                        <input type="text" class="form-control" id="TypeStatus" name="status_price[]"
                                                               value="{{ $price->status }}"  aria-describedby="nameHelp"
                                                               placeholder="الحالة "
                                                        >
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="delivery_price">السعر قبل الخصم</label>
                                                        <input type="text" class="form-control" id="delivery_price" name="delivery_prices[]"
                                                               value="{{$price->price}}" aria-describedby="nameHelp"
                                                               placeholder="السعر قبل الخصم">
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="delivery_price_after">السعر بعد الخصم </label>
                                                        <input type="text" class="form-control" id="delivery_price_after" name="delivery_prices_after[]"
                                                               value="{{$price->price_after}}" aria-describedby="nameHelp"
                                                               placeholder="السعر بعد الخصم">
                                                    </div>
                                                </div>

                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <label for="delivery_price_after">العملية</label>
                                                        <button type="button" id="{{ ($i-1) }}" class="btn btn-danger bt-rm">حذف</button>
                                                    </div>
                                                </div>



                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="row" style="margin-top: 10px">
                                    <div class="col">
                                        <label>{{trans('panel.customerType')}}</label>
                                        <div class="input-group">
                                            <div class="radio" style="margin-left: 5px">
                                                <label><input type="radio" value="0"
                                                              {{  $data->lang == 0 ? 'checked' :''}} name="customerType">{{trans('panel.all')}}
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="1"
                                                              {{  $data->lang == 1 ? 'checked' :''}}  name="customerType">{{trans('panel.customerAr')}}
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="2"
                                                              {{  $data->lang == 2 ? 'checked' :''}} name="customerType">{{trans('panel.customerTr')}}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px">
                                    <div class="col">
                                        <label>{{trans('panel.payType')}}</label>
                                        <div class="input-group">
                                            <div class="radio" style="margin-left: 5px">
                                                <label><input type="radio" value="0"
                                                              name="paymentMethod" {{  $data->payment_method == 0 ? 'checked' :''}} >{{trans('panel.all')}}
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="1"
                                                              name="paymentMethod" {{  $data->payment_method == 1 ? 'checked' :''}} >{{trans('panel.cash')}}
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label><input type="radio" value="2"
                                                              name="paymentMethod" {{  $data->payment_method == 2 ? 'checked' :''}}>{{trans('panel.creditCard')}}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if(count($workings) > 0)
                                <div class="row" style="margin-top: 10px ;background: antiquewhite ; padding-top: 15px;">
                                    <div class="col">

                                        <div class="form-group">
                                            <input id="workingTime" type="checkbox"
                                                   @if($data->is_work_time == 1 ){{ 'checked' }} @endif  name="workingTime"
                                                   value="1">
                                            <label for="workingTime">
                                                التوصيل غدا
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <div class="row   @if($data->is_work_time == 0 ){{ 'hidden' }} @endif  workingTimeCheck  mt-4" style=" ">
                                    <div class="col ">

                                        @foreach($workings as $working)
                                            <?php
                                            $hidden = 'hidden';
                                            $disabled = 'disabled';
                                            $checked = '';
                                            $price = '';
                                            $orders_number = '';
                                            ?>
                                            @foreach($locationsWorkTime as $locationWorkTime)

                                                @if($working->id == $locationWorkTime->work_time_id)
                                                    <?php
                                                    $hidden = '';
                                                    $disabled = '';
                                                    $checked = 'checked';
                                                    $price = $locationWorkTime->price;
                                                    $orders_number = $locationWorkTime->orders_number;
                                                    ?>
                                                @endif
                                            @endforeach
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <input id="work_{{$working->id}}" type="checkbox" class="working"
                                                           {{$checked}} name="working[]"
                                                           value="{{ $working->id }}">
                                                    <label for="work_{{$working->id}}">
                                                        {{ date('H:i',strtotime($working->time_to)) .'-'.date('H:i',strtotime($working->time_from)) }}
                                                    </label>

                                                </div>

{{--                                                <div class="col">--}}
{{--                                                    <input type="text"--}}
{{--                                                           {{$disabled}} class="form-control {{$hidden}} price_{{$working->id}}"--}}
{{--                                                           id="nameAr" name="price[]"--}}
{{--                                                           value="{{$price}}"--}}
{{--                                                           aria-describedby="nameHelp"--}}
{{--                                                           placeholder="سعر التوصيل">--}}
{{--                                                </div>--}}
                                                <div class="col">
                                                    <input type="text"
                                                           {{$disabled}} class="form-control {{$hidden}} ordersNumber_{{$working->id}}"
                                                           id="nameAr" name="ordersNumber[]"
                                                           value="{{$orders_number}}"
                                                           aria-describedby="nameHelp"
                                                           placeholder="الحد الاقصى للطلبات">
                                                </div>


                                            </div>

                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @if(count($timesWorkingDaily) > 0)
                                <div class="row" style="margin-top: 10px ;background: antiquewhite ; padding-top: 15px;">
                                    <div class="col">

                                        <div class="form-group">
                                            <input id="workingTimeDaily" type="checkbox"
                                                   @if($data->is_work_time_today == 1 ){{ 'checked' }} @endif  name="workingTimeDaily"
                                                   value="1">
                                            <label for="workingTimeDaily">
                                                توصيل اليوم </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row workingTimeDailyCheck  @if($data->is_work_time_today == 0 ){{ 'hidden' }} @endif " style=" ">
                                    <div class="col ">


                                        @foreach($timesWorkingDaily as $timeWorkingItem)
                                            <?php
                                            $hidden = 'hidden';
                                            $disabled = 'disabled';
                                            $checked = '';
                                            $priceTimesDaily = '';
                                            $ordersNumberTimesDaily = '';
                                            ?>
                                            @foreach($locationsWorkTimeDaily as $locationWorkTimeDaily)

                                                @if($timeWorkingItem->id == $locationWorkTimeDaily->work_time_id)
                                                    <?php
                                                    $hidden = '';
                                                    $disabled = '';
                                                    $checked = 'checked';
                                                    $priceTimesDaily = $locationWorkTimeDaily->price;
                                                    $ordersNumberTimesDaily = $locationWorkTimeDaily->orders_number;
                                                    ?>
                                                @endif

                                            @endforeach
                                                <div class="row mt-3">
                                                    <div class="col">
                                                        <input id="work_{{$timeWorkingItem->id}}"
                                                               class="workingTimesDaily" type="checkbox"
                                                               {{$checked}}  name="workingTimesDaily[]"
                                                               value="{{ $timeWorkingItem->id }}">
                                                        <label for="work_{{$timeWorkingItem->id}}">
                                                            {{ date('H:i',strtotime($timeWorkingItem->time_to)) .'-'.date('H:i',strtotime($timeWorkingItem->time_from)) }}
                                                        </label>
                                                    </div>
{{--                                                    <div class="col">--}}
{{--                                                        <input type="text"--}}
{{--                                                               class="form-control {{$hidden}} priceTimesDaily_{{$timeWorkingItem->id}}"--}}
{{--                                                               {{$disabled}} id="priceTimesDaily"--}}
{{--                                                               name="priceTimesDaily[]"--}}
{{--                                                               value="{{$priceTimesDaily}}"--}}
{{--                                                               aria-describedby="nameHelp"--}}
{{--                                                               placeholder="سعر التوصيل">--}}
{{--                                                    </div>--}}
                                                    <div class="col">
                                                        <input type="text"
                                                               class="form-control {{$hidden}} ordersNumberTimesDaily_{{$timeWorkingItem->id}}"
                                                               {{$disabled}} id="ordersNumberTimesDaily"
                                                               name="ordersNumberTimesDaily[]"
                                                               value="{{$ordersNumberTimesDaily}}"
                                                               aria-describedby="nameHelp"
                                                               placeholder="الحد الاقصى للطلبات">
                                                    </div>


                                                </div>



                                        @endforeach

                                    </div>
                                </div>
                                @endif
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="parent_id">نوع المنطقة</label>
                                    <select name="parent_id" id="parent_id" class="form-control">
                                        <option value="0"  {{ $data->parent_id == 0 ? 'selected' : '' }} >منطقة أساسية</option>
                                        @foreach($locations as $row)
                                            <option {{ $data->parent_id == $row->id ? 'selected' : '' }} value="{{ $row->id }}">{{ $row->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>

{{--                                <div class="form-group">--}}
{{--                                    <label for="country_id">الدولة</label>--}}
{{--                                    <select name="country_id" id="country_id" class="form-control">--}}
{{--                                        <option value="" disabled selected>اختر الدولة</option>--}}
{{--                                        @foreach($country as $row)--}}
{{--                                            <option {{ $data->country_id == $row->id ? 'selected' : '' }} value="{{ $row->id }}">{{ $row->name_ar }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                    <div class="form-group">
                                        <input data-plugin="switchery" data-color="#00897b" name="active"
                                               @if($data->active == 1) {{ "checked='checked'" }} @endif
                                               value="1" data-switchery="true" type="checkbox">
                                    </div>
                                    {{--<button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                        <div class="handle"></div>
                                    </button>--}}
                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.store_status')}}</h4>
                                    <div class="form-group">
                                        <input data-plugin="switchery" data-color="#00897b" name="store_status"
                                               @if($data->store_status == 1) {{ "checked='checked'" }} @endif
                                               value="1" data-switchery="true" type="checkbox">
                                    </div>
                                    {{--<button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                        <div class="handle"></div>
                                    </button>--}}
                                </div>

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block"
                                           value="{{trans('panel.send')}}"/>
                                    <a href="{{route('system.locations.view')}}"
                                       class="btn btn-danger btn-block">{{trans('panel.back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
@section('js')

    <script>
        $(document).ready(function () {

            $('#workingTime').change(function () {
                if ($(this).is(":checked")) {
                    $('.workingTimeCheck').removeClass('hidden');
                } else {
                    $('.workingTimeCheck').addClass('hidden');
                }

            });
            $('.working').change(function () {
                var id = $(this).val();


                if ($(this).is(":checked")) {
                    // $('.price_' + id).removeClass('hidden').prop("disabled", false);
                    $('.ordersNumber_' + id).removeClass('hidden').attr("disabled", false);
                } else {
                    // $('.price_' + id).addClass('hidden').prop("disabled", true);
                    $('.ordersNumber_' + id).addClass('hidden').attr("disabled", true);
                }

            });
            $('.workingTimesDaily').change(function () {
                var id = $(this).val();

                if ($(this).is(":checked")) {
                    // $('.priceTimesDaily_' + id).removeClass('hidden').prop("disabled", false);
                    $('.ordersNumberTimesDaily_' + id).removeClass('hidden').attr("disabled", false);
                } else {
                    // $('.priceTimesDaily_' + id).addClass('hidden').prop("disabled", true);
                    $('.ordersNumberTimesDaily_' + id).addClass('hidden').attr("disabled", true);
                }

            });
            $('#workingTimeDaily').change(function () {
                if ($(this).is(":checked")) {
                    $('.workingTimeDailyCheck').removeClass('hidden');
                } else {
                    $('.workingTimeDailyCheck').addClass('hidden');
                }

            });

            $('select[name=type]').change(function () {
                if ($(this).val() == 4) {
                    $('input[name=url]').removeClass('hidden');
                } else {
                    $('input[name=url]').addClass('hidden');
                }
            });

                @if(!empty($data->json_prices))
                    var i = '{{ count(json_decode($data->json_prices)) }}';
                @else
                    var i = 1;
                @endif
            $('#add').click(function(){
                i++;
                $('#dynamic_field').append('<div class="row" id="row_'+i+'">\n' +
                    '                                        <div class="col-2">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="TypeStatus">الحالة</label>\n' +
                    '                                                <input type="text" class="form-control" id="TypeStatus" name="status_price[]"\n' +
                    '                                                       value="" aria-describedby="nameHelp"\n' +
                    '                                                       placeholder="الحالة ">\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                        <div class="col-3">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="delivery_price">السعر قبل الخصم</label>\n' +
                    '                                                <input type="text" class="form-control" id="delivery_price" name="delivery_prices[]"\n' +
                    '                                                       value="" aria-describedby="nameHelp"\n' +
                    '                                                       placeholder="السعر قبل الخصم ">\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                        <div class="col-4">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="delivery_price_after">السعر بعد الخصم </label>\n' +
                    '                                                <input type="text" class="form-control" id="delivery_price_after" name="delivery_prices_after[]"\n' +
                    '                                                       value="" aria-describedby="nameHelp"\n' +
                    '                                                       placeholder="السعر بعد الخصم ">\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                        <div class="col-2">\n' +
                    '                                            <div class="form-group">\n' +
                    '                                                <label for="delivery_price_after">العملية</label>\n' +
                    '                                                <button type="button" id="'+i+'" class="btn btn-danger bt-rm">حذف</button>\n' +
                    '                                            </div>\n' +
                    '                                        </div>\n' +
                    '                                    </div>');
            });
            $(document).on('click', '.bt-rm', function(){
                var button_id = $(this).attr("id");
                //alert(button_id);
                $('#row_'+button_id+'').remove();
            });


        });
    </script>
@endsection


