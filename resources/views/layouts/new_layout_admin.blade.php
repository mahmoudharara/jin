<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('new_assets/css/bootstrap.min.css')}}"/>
    <link rel="stylesheet" href="{{ asset('new_assets/css/bootstrap-rtl.min.css')}}"/>
    <link rel="stylesheet" href="{{ asset('new_assets/css/animate.css')}}"/>
    <link rel="stylesheet" href="{{ asset('new_assets/fontawesome/css/all.css')}}"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.css">
    <style>
        .scroller {
            height: calc(100vh - 130px);
            width: 100%;
        }
    </style>
    <!-- remove file bootstrap-rtl in website ltr-->
    @if(Session::get('applocale') == 'tr')
        <link rel="stylesheet" href={{asset('css/app-ltr.css')}}/><!-- add file bootstrap in website rtl-->
        <!-- add file main-ltr in website rtl-->
    @endif

    @yield('css')

    <link rel="stylesheet" href="{{ asset('new_assets/css/style.css')}}"/>

    <title>Pazar index - Control Panel</title>
</head>

<body>


<div class="overlay-loader">
    <div class="loader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>


<section class="side-menu-mobile">
    <div class="menu-overlay"></div>
    <aside class="side-menu sm-mo">

        <figure class="mb-0">
            <a href="{{ url('/') }}"><img class="brand-img" style="width: 170px; height: 170px"
                                          src="{{$app_image}}" alt="..."></a>
        </figure>
        @if( auth()->user()->role_id == 4 ||  auth()->user()->role_id == 5)
            <h4>{{ $ordersTotal }}</h4>
            <p>{{trans('panel.salesValue')}}</p>
        @endif
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">{{trans('panel.main')}}</a></li>
                {{--
                                <li><a href="{{ route('system.sms.send') }}">رسائل sms</a></li>
                --}}

{{--                <li><a href="{{ route('users.view') }}">{{trans('panel.Users')}}</a></li>--}}
{{--                <li><a href="{{ route('category.view') }}">{{trans('panel.categoryManagement')}}</a></li>--}}
{{--                <li><a href="{{ route('items.view') }}">{{trans('panel.itemManagement')}}</a></li>--}}
{{--                <li><a href="{{ route('orders.view') }}">ارشيف الطلبات</a></li>--}}
{{--                <li><a href="{{ route('orders.ordersDaily') }}">ادارة الطلبات اليومية</a></li>--}}
{{--                <li><a href="{{ route('reports.invoice') }}">{{trans('panel.orderAndDistribution')}}</a></li>--}}
{{--                <li><a href="{{ route('customer.view') }}">{{trans('panel.customerManagement')}}</a></li>--}}
{{--                <li><a href="{{ route('notification.edit') }}">{{trans('panel.notificationManagement')}}</a></li>--}}
{{--                <li><a href="{{ route('reports.view') }}">{{trans('panel.reports')}}</a></li>--}}
{{--                <li><a href="{{ route('sales.view') }}">ادارة المبيعات </a></li>--}}
{{--                <li><a href="{{ route('stors.view') }}">ادارة المخازن </a></li>--}}
{{--                <li><a href="{{ route('delivery.view') }}">ادارة الموصلين </a></li>--}}
{{--                --}}{{--                @if (Auth::user()->can('permission-name'))--}}
{{--                --}}{{--                  --}}
{{--                --}}{{--                @endif--}}
{{--                <li><a href="{{ route('roles.all.index') }}">ادراة الصلاحيات</a></li>--}}
{{--                <li><a href="{{ route('updateCustomerLocationIndex') }}">طلبات تعديل عناوين</a></li>--}}

                <li><a href="{{ url('/') }}">{{trans('panel.main')}}</a></li>
                {{--
                                            <li><a href="{{ route('system.sms.send') }}">رسائل sms</a></li>
                --}}
                @if(Auth::user()->role_id == 4 || Auth::user()->role_id == 5)
                    <li><a href="{{ route('users.view') }}">{{trans('panel.Users')}}</a></li>
                @endif

                {{--                                @if(auth()->id() == 1)--}}
                {{--                                <li><a href="{{ route('apps.view') }}">{{trans('panel.Apps')}}</a></li>--}}
                {{--                                <li><a href="{{ route('country.view') }}">{{trans('panel.Country')}}</a></li>--}}
                {{--                                @endif--}}
                {{--                                @if (Auth::user()->can('countries_admins'))--}}
                {{--                                    <li><a href="{{ route('userCountry.index') }}">{{trans('panel.CountryAdmin')}} </a></li>--}}
                {{--                                @endif--}}


                {{--                                                                @if (Auth::user()->can('department_of_departments'))--}}
                {{--                                                                    <li><a href="{{ route('category.view') }}">{{trans('panel.categoryManagement')}}</a>--}}
                {{--                                                                    </li>--}}
                {{--                                                                @endif--}}
                {{--                                                                @if (Auth::user()->can('sub_departments_management'))--}}
                {{--                                                                    <li><a href="{{ route('sub.category.view') }}">{{trans('panel.Subcategory')}}</a>--}}
                {{--                                                                    </li>--}}
                {{--                                                                @endif--}}
                @if (Auth::user()->can('items_show'))
                    <li><a href="{{ route('items.view') }}">{{trans('panel.itemManagement')}}</a></li>
                @endif
                @if (Auth::user()->can('department_of_departments'))
                    <li><a href="{{ route('category.view') }}">{{trans('panel.categoryManagement')}}</a>
                    </li>
                @endif


                @if (Auth::user()->can('orders_daily_show'))
                    <li><a href="{{ route('orders.ordersDaily') }}"> {{trans('panel.OrderDailyManagement')}}</a></li>
                @endif
                @if (Auth::user()->can('orders_and_distribution'))
                    <li>
                        <a href="{{ route('reports.invoice') }}">{{trans('panel.orderAndDistribution')}}</a>
                    </li>
                @endif
                @if (Auth::user()->can('custumer_show'))
                    <li><a href="{{ route('customer.view') }}">{{trans('panel.customerManagement')}}</a>
                    </li>
                @endif



                {{--                                @if (Auth::user()->can('sales_administration'))--}}
                {{--                                    <li><a href="{{ route('sales.view') }}">ادارة المبيعات </a></li>--}}
                {{--                                @endif--}}


                @if (Auth::user()->can('stores_show'))
                    <li><a href="{{ route('stors.view') }}">{{trans('panel.StoreManagement')}}</a></li>
                @endif

                @if (Auth::user()->can('delivery_management'))
                    <li><a href="{{ route('delivery.view') }}">{{trans('panel.DeliveryManagement')}}</a></li>


                @endif

                {{--                                <li><a href="{{ route('reports.view') }}">التقارير</a></li>--}}


                {{--                                                                @if (Auth::user()->can('district_management'))--}}
                {{--                                                                    <li><a href="{{ route('system.locations.view') }}">{{trans('panel.areas')}}</a></li>--}}
                {{--                                                                @endif--}}

                {{--                                @if (Auth::user()->can('delivery_management'))--}}

                {{--                                    <li><a href="{{ route('delivery.view') }}">ادارة الموصلين </a></li>--}}
                {{--                                @endif--}}
                @if (Auth::user()->can('role_show'))

                    <li><a href="{{ route('roles.all.index') }}"> {{trans('panel.AuthorityManagement')}}</a></li>
                @endif


                {{--                                @if (Auth::user()->can('address_change_requests'))--}}
                {{--                                    <li><a href="{{ route('updateCustomerLocationIndex') }}">طلبات تعديل عناوين</a></li>--}}
                {{--                                @endif--}}
            </ul>

        </nav>
        <ul class="two-btn">
            <li><a href="{{ route('promo.view') }}">{{trans('panel.promoCode')}}</a></li>
            <li><a href="{{ route('sliders.view') }}">{{trans('panel.imageSlider')}}</a></li>
            <li><a href="{{ route('contacts.view') }}">
                    {{trans('panel.sms')}}

                    <button class="btn btn-sm count-m {{ $countM > 0 ? '': 'hidden' }}">
                        <span id="countM">{{ $countM > 0 ? $countM : '' }}</span>
                    </button>

                </a></li>
            {{--
                                    <li><a href="">المستخدمون و الإداريون</a></li>
            --}}
        </ul>

    </aside>
</section>

<!-- Start main-layout -->
<section class="main-layout">
    <div class="navbar-top">
        <nav class="navbar navbar-expand-md navbar-light bg-light">

            <button class="navbar-toggler" type="button">
                <i class="fa fa-bars fa-fw"></i>
            </button>

        </nav>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 bg-lighting">
                <aside class="side-menu">
                    <div class="scroller">
                        <figure class="mb-0">
                            <a href="{{ url('/') }}"><img class="brand-img" style="width: 150px; height: 130px"
                                                          src="{{$app_image}}" alt="..."></a>
                        </figure>
                        @if( auth()->user()->role_id == 4 ||  auth()->user()->role_id == 5)
                        <h4>{{ $ordersTotal }}</h4>
                        <p>{{trans('panel.salesValue')}}</p>
                        @endif
                        <nav>
                            <ul>
                                <li><a href="{{ url('/') }}">{{trans('panel.main')}}</a></li>
                                {{--
                                                            <li><a href="{{ route('system.sms.send') }}">رسائل sms</a></li>
                                --}}
                                @if(Auth::user()->role_id == 4 || Auth::user()->role_id == 5)
                                    <li><a href="{{ route('users.view') }}">{{trans('panel.Users')}}</a></li>
                                @endif

{{--                                @if(auth()->id() == 1)--}}
{{--                                <li><a href="{{ route('apps.view') }}">{{trans('panel.Apps')}}</a></li>--}}
{{--                                <li><a href="{{ route('country.view') }}">{{trans('panel.Country')}}</a></li>--}}
{{--                                @endif--}}
{{--                                @if (Auth::user()->can('countries_admins'))--}}
{{--                                    <li><a href="{{ route('userCountry.index') }}">{{trans('panel.CountryAdmin')}} </a></li>--}}
{{--                                @endif--}}


{{--                                                                @if (Auth::user()->can('department_of_departments'))--}}
{{--                                                                    <li><a href="{{ route('category.view') }}">{{trans('panel.categoryManagement')}}</a>--}}
{{--                                                                    </li>--}}
{{--                                                                @endif--}}
{{--                                                                @if (Auth::user()->can('sub_departments_management'))--}}
{{--                                                                    <li><a href="{{ route('sub.category.view') }}">{{trans('panel.Subcategory')}}</a>--}}
{{--                                                                    </li>--}}
{{--                                                                @endif--}}
                                @if (Auth::user()->can('items_show'))
                                    <li><a href="{{ route('items.view') }}">{{trans('panel.itemManagement')}}</a></li>
                                @endif
                                @if (Auth::user()->can('department_of_departments'))
                                    <li><a href="{{ route('category.view') }}">{{trans('panel.categoryManagement')}}</a>
                                    </li>
                                @endif


                                @if (Auth::user()->can('orders_daily_show'))
                                    <li><a href="{{ route('orders.ordersDaily') }}"> {{trans('panel.OrderDailyManagement')}}</a></li>
                                @endif
                                @if (Auth::user()->can('orders_and_distribution'))
                                    <li>
                                        <a href="{{ route('reports.invoice') }}">{{trans('panel.orderAndDistribution')}}</a>
                                    </li>
                                @endif
                                @if (Auth::user()->can('custumer_show'))
                                    <li><a href="{{ route('customer.view') }}">{{trans('panel.customerManagement')}}</a>
                                    </li>
                                @endif



{{--                                @if (Auth::user()->can('sales_administration'))--}}
{{--                                    <li><a href="{{ route('sales.view') }}">ادارة المبيعات </a></li>--}}
{{--                                @endif--}}


                                @if (Auth::user()->can('stores_show'))
                                    <li><a href="{{ route('stors.view') }}">{{trans('panel.StoreManagement')}}</a></li>
                                @endif

                                @if (Auth::user()->can('delivery_management'))
                                    <li><a href="{{ route('delivery.view') }}">{{trans('panel.DeliveryManagement')}}</a></li>


                                @endif

{{--                                <li><a href="{{ route('reports.view') }}">التقارير</a></li>--}}


{{--                                                                @if (Auth::user()->can('district_management'))--}}
{{--                                                                    <li><a href="{{ route('system.locations.view') }}">{{trans('panel.areas')}}</a></li>--}}
{{--                                                                @endif--}}

                                {{--                                @if (Auth::user()->can('delivery_management'))--}}

                                {{--                                    <li><a href="{{ route('delivery.view') }}">ادارة الموصلين </a></li>--}}
                                {{--                                @endif--}}
                                @if (Auth::user()->can('role_show'))

                                    <li><a href="{{ route('roles.all.index') }}"> {{trans('panel.AuthorityManagement')}}</a></li>
                                @endif


                                {{--                                @if (Auth::user()->can('address_change_requests'))--}}
                                {{--                                    <li><a href="{{ route('updateCustomerLocationIndex') }}">طلبات تعديل عناوين</a></li>--}}
                                {{--                                @endif--}}
                            </ul>
                        </nav>
                    </div>

                    <ul class="two-btn">
                        @if (Auth::user()->can('alerts_management'))
                            <li>
                                <a href="{{ route('notification.edit') }}">{{trans('panel.notificationManagement')}}</a>
                            </li>
                        @endif
                        @if (Auth::user()->can('promo_code_management'))
                            <li><a href="{{ route('promo.view') }}">{{trans('panel.promoCode')}}</a></li>

                        @endif

                            @if (Auth::user()->can('slider_management_offers'))
                                <li><a href="{{ route('slidersOffer.view') }}">{{trans('panel.slidersOffer')}}</a>
                                </li>
                            @endif

                        @if (Auth::user()->can('customer_message_management'))
                            <li><a href="{{ route('contacts.view') }}">
                                    {{trans('panel.sms')}}

                                    <button class="btn btn-sm count-m {{ $countM > 0 ? '': 'hidden' }}">
                                        <span id="countM">{{ $countM > 0 ? $countM : '' }}</span>
                                    </button>

                                </a></li>
                        @endif

                        {{--
                                                <li><a href="">المستخدمون و الإداريون</a></li>
                        --}}
                    </ul>
                </aside>
            </div>
            <div class="col-md-9 col-lg-10">
                @yield('content')
                <div class='modal fade modal-fade-in-scale-up' id='myModal'>
                    <div class='modal-dialog'>
                        <div class='modal-content'>
                            <div class='modal-header'>
                                <h3></h3>
                                <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                            </div>
                            <div class='modal-body'>
                                <p></p>
                            </div>
                            <div class='modal-footer'>
                                <button type="button" id='active_btn'
                                        class="btn btn-success waves-effect waves-classic">  {{trans('panel.yes')}}
                                </button>
                                <button type="button" class="btn btn-danger waves-effect waves-classic"
                                        data-dismiss="modal"> {{trans('panel.cancel')}}
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <div class='modal fade modal-fade-in-scale-up' id='delModal'>
                    <div class='modal-dialog'>
                        <div class='modal-content'>
                            <div class='modal-header'>
                                <h3></h3>
                                <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                            </div>
                            <div class='modal-body'>
                                <p></p>
                            </div>
                            <div class='modal-footer'>
                                <button type="button" id='btnYes1' class="btn btn-success waves-effect waves-classic">
                                    {{trans('panel.yes')}}
                                </button>
                                <button type="button" class="btn btn-danger waves-effect waves-classic"
                                        data-dismiss="modal"> {{trans('panel.cancel')}}
                                </button>

                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <div class='modal fade modal-fade-in-scale-up' id='delAllModal'>
                    <div class='modal-dialog'>
                        <div class='modal-content'>
                            <div class='modal-header'>
                                <h3></h3>
                                <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                            </div>
                            <div class='modal-body'>
                                <p></p>
                            </div>
                            <div class='modal-footer'>
                                <button type="button" id='btnDeleteAll'
                                        class="btn btn-success waves-effect waves-classic">  {{trans('panel.yes')}}
                                </button>
                                <button type="button" class="btn btn-danger waves-effect waves-classic"
                                        data-dismiss="modal"> {{trans('panel.cancel')}}
                                </button>

                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <div class='modal fade modal-fade-in-scale-up' id='ActivationAllModal'>
                    <div class='modal-dialog'>
                        <div class='modal-content'>
                            <div class='modal-header'>
                                <h3></h3>
                                <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                            </div>
                            <div class='modal-body'>
                                <p></p>
                            </div>
                            <div class='modal-footer'>
                                <button type="button" id='btnActivationAll'
                                        class="btn btn-success waves-effect waves-classic">
                                    {{trans('panel.yes')}}

                                </button>
                                <button type="button" class="btn btn-danger waves-effect waves-classic"
                                        data-dismiss="modal"> {{trans('panel.cancel')}}
                                </button>

                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>

                <div class='modal fade modal-fade-in-scale-up' id='offerDeleteModal'>
                    <div class='modal-dialog'>
                        <div class='modal-content'>
                            <div class='modal-header'>
                                <h3></h3>
                                <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                            </div>
                            <div class='modal-body'>
                                <p></p>
                            </div>
                            <div class='modal-footer'>
                                <button type="button" id='btnYesDeleteOffer'
                                        class="btn btn-success waves-effect waves-classic">  {{trans('panel.yes')}}
                                </button>
                                <button type="button" class="btn btn-danger waves-effect waves-classic"
                                        data-dismiss="modal"> {{trans('panel.cancel')}}
                                </button>

                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End main-layout -->


<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="{{ asset('new_assets/js/jquery-3.3.1.slim.min.js') }}"></script>
<script src="{{ asset('new_assets/js/popper.min.js') }}"></script>
<script src="{{ asset('new_assets/js/jquery-3.3.1.min.js') }}"></script>
<script src="http://code.jquery.com/ui/1.11.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.js"></script>
<script src="{{ asset('new_assets/js/wow.min.js') }}"></script>
<script src="{{ asset('new_assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('new_assets/chartjs/chart.bundle.min.js') }}"></script>
<script src="{{ asset('new_assets/chartjs/chartjs.min.js') }}"></script>
<script src="{{ asset('new_assets/js/plugin.js') }}"></script>
<script src="https://js.pusher.com/4.3/pusher.min.js"></script>
<script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('149056c47a63054226b1', {
        cluster: 'mt1',
        forceTLS: true
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function (data) {
        var obj = JSON.parse(data.data);

        var count = parseInt($('#countNotify').text());

        $('#countNotify').text((count + 1));
        var base_url = '{{ env("SYSTEM_URL") }}';
        if (obj.type == 1) {
            $('#notfiyHtml').prepend('<a href="' + base_url + 'customer/edit/' + obj.id + '" class="dropdown-item">' +
                ' ' + obj.title_ar + ' ' +
                '                        &nbsp;' +
                ' ' + obj.created_at + ' ' +
                '                    </a>');
        } else if (obj.type == 2) {
            $('#notfiyHtml').prepend('<a href="' + base_url + 'contacts/all' + '" class="dropdown-item">' +
                ' ' + obj.title_ar + ' ' +
                '                        &nbsp;' +
                ' ' + obj.created_at + ' ' +
                '                    </a>');
        } else {
            $('#notfiyHtml').prepend('<a href="' + base_url + 'orders/items/' + obj.id + '" class="dropdown-item">' +
                ' ' + obj.title_ar + ' ' +
                '                        &nbsp;' +
                ' ' + obj.created_at + ' ' +
                '                    </a>');
        }


    });
</script>

<script>

    $(document).ready(function () {

        $('.overlay-loader').addClass('hidden');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ajaxStart(function () {
            $('.overlay-loader').removeClass('hidden');
        });

        $(document).ajaxComplete(function () {
            $('.overlay-loader').addClass('hidden');
        });


        setInterval(function () {
            $.ajax({
                url: '{{ route('contacts.new') }}',
                type: 'POST',
                beforeSend: function () {
                    $('.overlay-loader').addClass('hidden');
                },
                success: function (data) {
                    $('#countM').text(data);
                    if (data > 0) {
                        $('.count-m').removeClass('hidden');
                    } else {
                        $('.count-m').addClass('hidden');
                    }

                }
            });
        }, 5000);


        $('select[name=countries_data]').change(function () {
            let id = $(this).val();
            $.ajax({
                url: '{{ route('users.change.country') }}',
                type: 'POST',
                data: {id : id},
                success: function (data) {
                    window.location.href = '{{ route('home') }}';
                }
            });
        });

    });


</script>

<script>
    new SimpleBar($('.scroller')[0]);
</script>

@yield('js')

</body>
</html>
