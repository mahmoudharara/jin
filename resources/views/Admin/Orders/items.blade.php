@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.min.css">

    <style>
        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(-115px) !important;
        }

        .sub_menu_autocomplate {
            position: absolute;
            top: 100%;
            z-index: 1;
            background-color: #f5f5f5;
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 6px 0 rgba(0, 0, 6, 0.08);
            overflow: hidden;
            height: 163px;
            overflow-y: scroll;
            display: none;
            transform: translateY(5px);
        }

        .sub_menu_autocomplate.active {
            display: block;
            transform: translateY(0px);
        }

        .sub_menu_autocomplate li:not(:last-of-type) {
            border-bottom: 1px solid #eee;
        }

        .sub_menu_autocomplate li {
            padding: 10px;
            cursor: pointer;
        }
    </style>
@endsection

@section('content')
    <?php
    $paramerer = Route::current()->parameters();
    ?>
    <input type="hidden" id="orderId" value="{{$paramerer['id']}}">
    <section class="main-content" id="PrintSection">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.viewOrdersOrderNo')}}{{ $data->id }} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
            <div class="row">
                <div class="col">
                    <p>
                        <span> {{trans('panel.name')}}:</span>
                        <span> {{$data->customer_data['first_name'].' '.$data->customer_data['last_name']}}</span>
                        &nbsp;
                        &nbsp;
                        <span>{{trans('panel.mobile')}}:</span>
                        <span> {{$data->customer_data['mobile']}}</span>
                    </p>
                    <p>
                        <span>{{trans('panel.orderDate')}}:</span>
                        <span>

                            <input type="date" name="order_date" onchange="changeDate(event)" max="{{ date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day')) }}" value="{{$data->order_date }}">


                        </span>
                        &nbsp;
                        &nbsp;
                        <span>{{trans('panel.deliverdDate')}}:</span>
                        <span>
                            <select name="order_time_id">
                                <option value="0">{{trans('panel.SelectDeliveryTime')}}</option>
                                @foreach($times as $time)
                                    <option {{ $time->id == $data->order_time_id ? 'selected' : '' }} value="{{ $time->id }}">{{ date('H:i',strtotime($time->time_from)) .' - '.date('H:i',strtotime($time->time_to)) }}</option>
                                @endforeach
                            </select>


                                {{--@if(isset(json_decode($data->data)->time->time_from))
                                {{ date('H:i',strtotime(json_decode($data->data)->time->time_from)) .' - '.date('H:i',strtotime(json_decode($data->data)->time->time_to))}}

                                @endif--}}
                        </span>
                    </p>

                    <p>
                        <span>{{trans('panel.address')}}:</span>
                        <span>
                            <select name="location_customer_id">
                                <option value="0" disabled> {{trans("panel.SelectAddress")}}</option>
                                @foreach($location_customer as $c)
                                    <option {{ $c->id == $data->location_id ? 'selected' : '' }} value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>

{{--                            <a target="_blank"--}}
{{--                                  href="https://maps.google.com/maps?q=loc:{{ json_decode($data->data)->location->latitude }},{{ json_decode($data->data)->location->longitude }}">{{json_decode($data->data)->location->name}}</a>--}}
{{--                        --}}
                        </span>
                    </p>

                    @foreach($ccc[0]->address_data as $row)
                        @if($data->location_id == $row->id)
                        @foreach($places as $place)
                            <p>
                                <span>{{ $place->name_ar }} :</span>
                                <span style="background-color: #e4e4e4">  @foreach($row->Places as $cc)@if($cc->place_id == $place->id){!! $cc->details !!}@break(0) @endif @endforeach  </span>  --

                            </p>
                        @endforeach
                        @endif
                    @endforeach

                                        <p>
                                            <span>{{trans("panel.CustomerNote")}}:</span>
                                            <span>  {{ $data->note }}</span>
                                        </p>




                    <p>
                        <span>{{trans('panel.totalBeforeAmount')}}:</span>
                        <span> {{ $data->total_before }}</span>
                    </p>
                    <p>
                        <span>{{trans('panel.discount')}}:</span>
                        <span> {{ $data->discount }}</span>
                    </p>
                    <p>
                        <span>{{trans("panel.DeliveryPrice")}}:</span>
                        <span>
                            <form method="post" action="{{ route("orders.change.delivery_price" ,$data->id) }}">
                                @csrf
                                <input type="text" name="delivery_price" value="{{ $data->delivery_price }}">
                                <input type="submit" value="حفظ" >
                            </form>
                        </span>
                    </p>
                    <p>
                        <span>{{trans('panel.totalAmount')}}:</span>
                        <span> {{ $data->total_after }}</span>
                    </p>


                    <p>
                        <span>{{trans("panel.DelivaryAmmount")}}:</span>
                        <span>  {{ $data->delivery_amount }}</span>
                    </p>
                    <p>
                        <span>{{trans("panel.DelivaryNote")}}:</span>
                        <span>  {{ $data->delivery_notes }}</span>
                    </p>


                    <p>
                        <a href="{{ route('orders.export.pdf.items',$data->id) }}"
                           class="btn btn-primary print">{{trans('panel.print')}}</a>
                        <a href="{{ route('orders.export.pdf.items',$data->id) }}" class="btn btn-success pdf">PDF</a>
                        <button data-id="{{$data->id}}" class="btn btn-success printData">طباعة تجريبي</button>
                    </p>
                </div>
                <div class="col">
                    <div id="map" style="width: 80%; height: 300px"></div>
                </div>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                اضافة صنف
            </button>
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">{{trans('panel.addItem')}} </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="form-group inputsw bgblack">
                                <label class="n_label">{{trans('panel.SelectItem')}}</label>
                                <input type="text" class="input_future_message form-control" data-id="" name="id">
                                <div class="sub_menu_autocomplate ">
                                    <ul id="itemAjx">

                                    </ul>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="quantity">{{trans('panel.amount')}}</label>
                                        <input type="number" class="form-control" id="quantityNewItem"
                                               name="quantityNewItem" value=" " placeholder="{{trans('panel.amount')}}">
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="quantity">{{trans('panel.Store')}} </label>

                                        <select name="location_id" class="form-control">
                                            @foreach($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input"   id="isGift"  >
                                        <label class="custom-control-label " style="padding-right: 30px;" for="isGift"> {{trans('panel.AddASGift')}}</label>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('panel.back')}}</button>
                            <button type="button" class="btn btn-primary AddItem">{{trans('panel.Add')}}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-tabs">
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable" cellspacing="10">
                            <thead>
                            <tr>
                                <th class="text-center" scope="col">#</th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.productName')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.amount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.price')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.totalPrice')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-danger text-center">
                                    <i class="fa fa-trash fa-fw"></i>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $i = 1; ?>
                            @foreach ($data->Items_data as $val)
                                <tr>
                                    <td class="text-center">
                                        {{($i++)}}
                                    </td>

                                    <td>
                                        <div class="media align-items-center">
                                            <figure>
                                                <img src="{{ env('Upload_URL').json_decode($val['data'])->image }}"
                                                     alt="{{ json_decode($val['data'])->name_ar }}">
                                            </figure>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ json_decode($val['data'])->name_ar }}</h5>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="lable-me clicks" data-title="{{trans('panel.UpdateAmountItem')}} "
                                             data-field="quantity" data-id="{{$val->id}}">
                                            <lable>{{ $val->quantity }}</lable>
                                        </div>

                                    </td>
                                    <td class="text-center">
                                        @if ($val['quantity'] != 0)
                                            {{ $val['total_price'] / $val['quantity'] }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($val->is_gift == 1)
                                            {{trans('panel.Gift')}}
                                        @else
                                            {{ $val['total_price'] }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="javascript:;" class="text-danger  delete-confirm-item "
                                           data-message='{{trans('file.Delete')}}' data-id="{{$val->id}}"><i
                                                class="fa fa-trash fa-fw"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&callback=initMap"
            async defer></script>

    <script src="{{ asset('new_assets/js/print.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.all.min.js"></script>

    <script>
        var map;
        var lat = '{{json_decode($data->data)->location->latitude}}';
        var long = '{{json_decode($data->data)->location->longitude}}';

        function initMap() {
            var myLatLng = {lat: parseFloat(lat), lng: parseFloat(long)};

            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 4,
                center: myLatLng
            });

            var marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                title: '{{ json_decode($data->data)->location->name }}'
            });
        }

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }

        //$('.print').printPage();

        /*$('.print').click(function() {
            printDiv('PrintSection')
        });*/
        function printExternal(id) {
            var baseurl = window.location.origin;
            var printWindow = window.open(baseurl + '/new/public/printBilling/' + id, 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
            printWindow.addEventListener('load', function () {
                printWindow.print();
                // printWindow.close();
            }, true);
            // console.log('https://stat.testarapeak.com/printBilling/'+id +'/'+rewared);
        }

        $('.printData').click(function () {
            var id = $(this).data('id');
            printExternal(id);
        });
        var t;
        $(".dataTable").on("click", ".delete-confirm-item", function (e) {
            e.preventDefault();
            t = $(this);
            var message = $(this).data('message');
            $('#delModal .modal-header h3').html(message);
            $('#delModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
            $('#delModal').modal('show');
        });

        $('#btnYes1').click(function () {
            var id = $(t).data('id');

            $.ajax({
                type: 'post',
                url: '{{route('orders.deleteItem')}}',
                data: {
                    'id': id,
                },
                success: function (data) {
                    location.reload();
                }
            });
        });
        $('.dataTable').on('click', '.clicks', function (e) {
            var t = $(this);
            var field = $(this).data('field');
            var title = $(this).data('title');
            var item_id = $(this).data('id');
            swal({
                title: title,
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: false,
                confirmButtonText: '{{trans("panel.save")}}',
                showLoaderOnConfirm: true,
                preConfirm: (value) => {

                    if (value && value.match(/^-?\d*(\.\d+)?$/)) {
                        $.ajax({
                            url: '{{ route('orders.updateItem') }}',
                            type: 'post',
                            data: {
                                'id': item_id,
                                'field': field,
                                'value': value,
                            },
                            success: function (data) {
                                if (data == -1) {
                                    swal.showValidationMessage(
                                        '{{trans('file.ServerError')}}'
                                    );
                                    return false;
                                } else {
                                    location.reload();
                                }


                            }
                        });
                    } else {
                        swal.showValidationMessage(
                                '{{trans('file.InputError')}}'
                        );
                        return false;
                    }

                },
                allowOutsideClick: () => !swal.isLoading()
            }).then((result) => {

            });
        });

        $('.input_future_message').keyup(function () {
            // $('.sub_menu_autocomplate').addClass('active')
            var self = $(this);

            if (self.val() != '') {
                $.ajax({
                    url: '{{url('items/getToSelect')}}',
                    type: 'GET',

                    data: {key: self.val()},

                    success: function (data) {
                        var results = data;
                        html = [];
                        jQuery.each(results, function (i, e) {
                            var image = '{{url("imageItem/50x50/")}}' + '/' + e.image;
                            html.push('<li data-id=' + e.id + '> <img src=' + image + ' width="50">' + e.name + ' </li>');
                        });

                        $('#itemAjx').html(html);
                        $('.sub_menu_autocomplate').addClass('active')
                    }
                });


            } else {
                $('.sub_menu_autocomplate').removeClass('active')
            }
        });
        $(document).on('click', '.sub_menu_autocomplate li', function () {
            $('.sub_menu_autocomplate').removeClass('active');
            var text = $(this).text();
            var id = $(this).data('id');



            $('.input_future_message').val(text.trim());
            $('.input_future_message').attr("data-id", id);
        });

        $(document).on('click', '.AddItem', function () {
            var id =   $('.input_future_message').data('id');
            var isGift;
            var quantityNewItem = $('#quantityNewItem').val();

            var orderId = $('#orderId').val();
            if ($('#isGift').is(":checked"))
            {
                  isGift =1;
            }else {
                isGift =0;
            }
            $.ajax({
                url: '{{url('items/order/addItem')}}',
                type: 'POST',
                data: {
                    id: id,
                    quantityNewItem: quantityNewItem,
                    orderId: orderId,
                    isGift: isGift,
                    location_id : $('select[name=location_id]').val()
                },
                success: function (data) {
                     location.reload();
                },
                error: function (err) {
                    if (err.status == 422) {

                        console.warn(err.responseJSON.errors);
                        // display errors on each form field
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');

                            el.after($('<span style="color: red;">' + error[0] + '</span>'));
                        });
                    }
                }
            });


        });
        // $('.sub_menu_autocomplate li').click(function(){
        // });
        $(document).click(function () {
            $('.sub_menu_autocomplate').removeClass('active')
        });

        function changeDate(e){
            alert(e.target.value);
            $.ajax({
                url: '{{ route("orders.change.date") }}',
                type: 'POST',
                data: {
                    order_date: e.target.value,
                    order_id : "{{ $data->id }}"
                },
                success: function (data) {
                    console.log(data);
                }
            });
        }
        <!--$('input[name=order_date]').onchange(function () {-->
        <!--    $.ajax({-->
        <!--        url: '{{ route("orders.change.date") }}',-->
        <!--        type: 'POST',-->
        <!--        data: {-->
        <!--            order_date: $(this).val(),-->
        <!--            order_id : "{{ $data->id }}"-->
        <!--        },-->
        <!--        success: function (data) {-->
        <!--            console.log(data);-->
        <!--        }-->
        <!--    });-->
        <!--});-->

        $('select[name=order_time_id]').change(function (e) {
            let order_time_id = $(this).val();
            $.ajax({
                url: '{{ route("orders.change.time") }}',
                type: 'POST',
                data: {
                    order_time_id: order_time_id,
                    order_id : "{{ $data->id }}"
                },
                success: function (data) {
                    console.log(data);
                }
            });
        });

        $('select[name=location_customer_id]').change(function (e) {
            let location_customer_id = $(this).val();
            $.ajax({
                url: '{{ route("orders.change.location") }}',
                type: 'POST',
                data: {
                    location_customer_id: location_customer_id,
                    order_id : "{{ $data->id }}"
                },
                success: function (data) {
                    window.location.reload();
                    console.log(data);
                }
            });
        });

    </script>
@endsection

