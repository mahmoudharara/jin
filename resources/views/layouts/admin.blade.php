<!DOCTYPE html>
<html class="no-js css-menubar" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap material admin template">
    <meta name="author" content="">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> Pazar  لوحة التحكم | </title>

    <link rel="apple-touch-icon" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('global/css/bootstrap.min.css')}} ">
    <link rel="stylesheet" href="{{ asset('global/css/bootstrap-extend.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/site.min.css') }}">

    <!-- Plugins -->
    <link rel="stylesheet" href="{{ asset('global/vendor/animsition/animsition.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/asscrollable/asScrollable.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/switchery/switchery.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/intro-js/introjs.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/slidepanel/slidePanel.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/flag-icon-css/flag-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/chartist/chartist.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/datatables.net-buttons-bs4/dataTables.buttons.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/examples/css/tables/datatable.css') }}">
    <!--<link rel="stylesheet" href="assets/examples/css/dashboard/v1.css">-->



    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-tokenfield/bootstrap-tokenfield.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-select/bootstrap-select.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/icheck/icheck.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/switchery/switchery.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/asrange/asRange.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/ionrangeslider/ionrangeslider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/asspinner/asSpinner.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/clockpicker/clockpicker.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/ascolorpicker/asColorPicker.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-touchspin/bootstrap-touchspin.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/jquery-labelauty/jquery-labelauty.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-maxlength/bootstrap-maxlength.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/jquery-strength/jquery-strength.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/multi-select/multi-select.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/typeahead-js/typeahead.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/examples/css/forms/advanced.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap-markdown/bootstrap-markdown.css') }}">


    <!-- Plugins -->
    <link rel="stylesheet" href="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">


    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('global/fonts/material-design/material-design.min.css') }}">
    <link rel="stylesheet" href="{{ asset('global/fonts/brand-icons/brand-icons.min.css') }}">
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>

    <!-- Bootstrap RTl for directions -->
    <link rel="stylesheet" href="{{ asset('global/css/bootstrap-rtl.min.css') }}"/>
    <!-- custom RTl for directions -->
    <link rel="stylesheet" href="{{ asset('global/css/custom-rtl.css') }}"/>
    <link rel="stylesheet" href="{{ asset('global/css/rtl.css') }}"/>

{{--<!--[if lt IE 9]>
<script src="global/vendor/html5shiv/html5shiv.min.js"></script>
<![endif]-->

<!--[if lt IE 10]>
<script src="global/vendor/media-match/media.match.min.js"></script>
<script src="global/vendor/respond/respond.min.js"></script>
<![endif]-->--}}

<!-- Scripts -->
    <script src="{{ asset('global/vendor/breakpoints/breakpoints.js') }}"></script>
    <script>
        Breakpoints();
    </script>



    <style>
        .loading{
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ddd;
            opacity: 0.6;
            z-index: 99999;
            display: none;
        }

        .lds-roller {
            display: inline-block;
            position: relative;
            width: 64px;
            height: 64px;
            margin-top: 23%;
            margin-right: 46%;
        }
        .lds-roller div {
            animation: lds-roller 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
            transform-origin: 32px 32px;
        }
        .lds-roller div:after {
            content: " ";
            display: block;
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fff;
            margin: -3px 0 0 -3px;
        }
        .lds-roller div:nth-child(1) {
            animation-delay: -0.036s;
        }
        .lds-roller div:nth-child(1):after {
            top: 50px;
            left: 50px;
        }
        .lds-roller div:nth-child(2) {
            animation-delay: -0.072s;
        }
        .lds-roller div:nth-child(2):after {
            top: 54px;
            left: 45px;
        }
        .lds-roller div:nth-child(3) {
            animation-delay: -0.108s;
        }
        .lds-roller div:nth-child(3):after {
            top: 57px;
            left: 39px;
        }
        .lds-roller div:nth-child(4) {
            animation-delay: -0.144s;
        }
        .lds-roller div:nth-child(4):after {
            top: 58px;
            left: 32px;
        }
        .lds-roller div:nth-child(5) {
            animation-delay: -0.18s;
        }
        .lds-roller div:nth-child(5):after {
            top: 57px;
            left: 25px;
        }
        .lds-roller div:nth-child(6) {
            animation-delay: -0.216s;
        }
        .lds-roller div:nth-child(6):after {
            top: 54px;
            left: 19px;
        }
        .lds-roller div:nth-child(7) {
            animation-delay: -0.252s;
        }
        .lds-roller div:nth-child(7):after {
            top: 50px;
            left: 14px;
        }
        .lds-roller div:nth-child(8) {
            animation-delay: -0.288s;
        }
        .lds-roller div:nth-child(8):after {
            top: 45px;
            left: 10px;
        }
        @keyframes lds-roller {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

    </style>


</head>
<body class="animsition site-navbar-small dashboard">
<!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade
    your browser</a> to improve your experience.</p>
<![endif]-->


<section class="loading">
<div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
</section>




<nav class="site-navbar navbar navbar-default navbar-fixed-top navbar-mega" role="navigation">

    <div class="navbar-header">
        <button type="button" class="navbar-toggler hamburger hamburger-close navbar-toggler-left hided"
                data-toggle="menubar">
            <span class="sr-only">Toggle navigation</span>
            <span class="hamburger-bar"></span>
        </button>
        <button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-collapse"
                data-toggle="collapse">
            <i class="icon md-more" aria-hidden="true"></i>
        </button>
        <a class="navbar-brand navbar-brand-center" href="{{ url('/') }}">
            <img class="navbar-brand-logo navbar-brand-logo-normal" src="{{asset('logo.jpg')}}"
                 title="Remark">
            <img class="navbar-brand-logo navbar-brand-logo-special" src="{{asset('logo.jpg')}}"
                 title="Remark">
            <span class="navbar-brand-text hidden-xs-down"> Pazar </span>
        </a>
        <button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-search"
                data-toggle="collapse">
            <span class="sr-only">Toggle Search</span>
            <i class="icon md-search" aria-hidden="true"></i>
        </button>
    </div>

    <div class="navbar-container container-fluid">
        <!-- Navbar Collapse -->
        <div class="collapse navbar-collapse navbar-collapse-toolbar" id="site-navbar-collapse">
            <!-- Navbar Toolbar -->
            <ul class="nav navbar-toolbar">
                <li class="nav-item hidden-float" id="toggleMenubar">
                    <a class="nav-link" data-toggle="menubar" href="#" role="button">
                        <i class="icon hamburger hamburger-arrow-left">
                            <span class="sr-only">Toggle menubar</span>
                            <span class="hamburger-bar"></span>
                        </i>
                    </a>
                </li>
                <li class="nav-item hidden-float">
                    <a class="nav-link icon md-search" data-toggle="collapse" href="#" data-target="#site-navbar-search"
                       role="button">
                        <span class="sr-only">Toggle Search</span>
                    </a>
                </li>
            </ul>
            <!-- End Navbar Toolbar -->

            <!-- Navbar Toolbar Right -->
            <ul class="nav navbar-toolbar navbar-right navbar-toolbar-right">

                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)" title="Notifications"
                       aria-expanded="false" data-animation="scale-up" role="button">
                        <i class="icon md-notifications" aria-hidden="true"></i>
                        @if(count(auth()->user()->unreadNotifications) > 0)
                            <span class="badge badge-pill badge-danger up" id="countNotify">{{ count(auth()->user()->unreadNotifications) }}</span>
                      @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-media" role="menu">
                        <div class="dropdown-menu-header">
                            <h5>الاشعارات</h5>
                        </div>

                        <div class="list-group">
                            <div data-role="container">
                                <div data-role="content" id="notfiyHtml">
                                    @if(count(auth()->user()->unreadNotifications) == 0)
                                      <p class="text-center">لا يوجد اشعارات</p>
                                    @else
                                        @foreach(auth()->user()->unreadNotifications as $notfiy)
                                        <a class="list-group-item dropdown-item" href="{{ route('orders.show.items',$notfiy->data['id'])}}" role="menuitem">
                                            <div class="media">
                                                <div class="pr-10">
                                                    <i class="icon wb-order bg-red-600 white icon-circle" aria-hidden="true"></i>
                                                </div>
                                                <div class="media-body">
                                                    <h6 class="media-heading">
                                                        {!! $notfiy->data['title_ar'] !!}
                                                    </h6>
                                                    <time class="media-meta">{{ $notfiy->data['data']['created_at'] }}</time>
                                                </div>
                                            </div>
                                        </a>
                                            <?php $notfiy->markAsRead(); ?>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-menu-footer">
                            <a class="dropdown-menu-footer-btn" href="javascript:void(0)" role="button">
                                <i class="icon wb-settings" aria-hidden="true"></i>
                            </a>
                            <a class="dropdown-item" href="javascript:void(0)" role="menuitem">
                                جميع الاشعارات
                            </a>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)" data-animation="scale-up"
                       aria-expanded="false" role="button">
                        <span class="flag-icon flag-icon-us"></span>
                    </a>
                    <div class="dropdown-menu" role="menu">
                        @foreach (Config::get('languages') as $lang => $language)
                            @if ($lang != App::getLocale())
                                <a class="dropdown-item" role="menuitem"  href="{{ route('lang.switch', $lang) }}">
                                    <span class="flag-icon flag-icon-gb"></span>
                                    {{$language}}
                                </a>
                            @endif
                    @endforeach


                        {{--<a class="dropdown-item" href="{{ route('lang_Change','ar') }}" role="menuitem">
                            <span class="flag-icon flag-icon-gb"></span>
                            English
                        </a>--}}
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link navbar-avatar" data-toggle="dropdown" href="#" aria-expanded="false"
                       data-animation="scale-up" role="button">
                <span class="avatar avatar-online">
                  <img src="{{asset('global/portraits/5.jpg')}}" alt="...">
                  <i></i>
                </span>
                    </a>
                    <div class="dropdown-menu" role="menu">
                        <a class="dropdown-item" href="#" role="menuitem"><i class="icon md-settings" aria-hidden="true"></i>
                            الملف الشخصي</a>
                        <a class="dropdown-item" href="#" role="menuitem"><i class="icon md-settings" aria-hidden="true"></i>
                            الاعدادت</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            تسجيل الخروج
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
                <li class="nav-item hidden-sm-down" id="toggleFullscreen">
                    <a class="nav-link icon icon-fullscreen" data-toggle="fullscreen" href="#" role="button">
                        <span class="sr-only">Toggle fullscreen</span>
                    </a>
                </li>

            </ul>
            <!-- End Navbar Toolbar Right -->
        </div>
        <!-- End Navbar Collapse -->

        <!-- Site Navbar Seach -->
        <div class="collapse navbar-search-overlap" id="site-navbar-search">
            <form role="search">
                <div class="form-group">
                    <div class="input-search">
                        <i class="input-search-icon md-search" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="site-search" placeholder="Search...">
                        <button type="button" class="input-search-close icon md-close" data-target="#site-navbar-search"
                                data-toggle="collapse" aria-label="Close"></button>
                    </div>
                </div>
            </form>
        </div>
        <!-- End Site Navbar Seach -->
    </div>
</nav>
<div class="site-menubar">
    <div class="site-menubar-body">
        <div>
            <div>
                <ul class="site-menu" data-plugin="menu">
                    <li class="site-menu-category">لوحة التحكم</li>


                    <li class="site-menu-item">
                        <a  href="{{ route('category.view') }}">
                            <i class="site-menu-icon md-view-compact"></i>
                            <span class="site-menu-title">التصنيفات</span>

                            {{--@if(App::getLocale() == 'ar')
                                {{ trans('file.Delete') }}
                            @endif--}}
                        </a>
                    </li>

                    <li class="dropdown site-menu-item has-sub">
                        <a data-toggle="dropdown" href="javascript:void(0)" data-dropdown-toggle="false">
                            <i class="site-menu-icon md-view-compact" aria-hidden="true"></i>
                            <span class="site-menu-title">الوحدات</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="site-menu-scroll-wrap is-list">
                                <div>
                                    <div>
                                        <ul class="site-menu-sub site-menu-normal-list">
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('units.view') }}">
                                                    <span class="site-menu-title">عرض  الوحدات</span>
                                                </a>
                                            </li>
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('units.add') }}">
                                                    <span class="site-menu-title">إضافة وحدة</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="dropdown site-menu-item has-sub">
                        <a data-toggle="dropdown" href="javascript:void(0)" data-dropdown-toggle="false">
                            <i class="site-menu-icon md-view-compact" aria-hidden="true"></i>
                            <span class="site-menu-title">الميزات</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="site-menu-scroll-wrap is-list">
                                <div>
                                    <div>
                                        <ul class="site-menu-sub site-menu-normal-list">
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('features.view') }}">
                                                    <span class="site-menu-title">عرض  الميزات</span>
                                                </a>
                                            </li>
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('features.add') }}">
                                                    <span class="site-menu-title">إضافة ميزة</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>


                    <li class="dropdown site-menu-item has-sub">
                        <a data-toggle="dropdown" href="javascript:void(0)" data-dropdown-toggle="false">
                            <i class="site-menu-icon md-view-compact" aria-hidden="true"></i>
                            <span class="site-menu-title">الأصناف</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="site-menu-scroll-wrap is-list">
                                <div>
                                    <div>
                                        <ul class="site-menu-sub site-menu-normal-list">
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('items.view') }}">
                                                    <span class="site-menu-title">عرض  الأصناف</span>
                                                </a>
                                            </li>
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('items.add') }}">
                                                    <span class="site-menu-title">إضافة صنف</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>


                    <li class="dropdown site-menu-item has-sub">
                        <a data-toggle="dropdown" href="javascript:void(0)" data-dropdown-toggle="false">
                            <i class="site-menu-icon md-view-compact" aria-hidden="true"></i>
                            <span class="site-menu-title">السلايدر</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="site-menu-scroll-wrap is-list">
                                <div>
                                    <div>
                                        <ul class="site-menu-sub site-menu-normal-list">
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('sliders.view') }}">
                                                    <span class="site-menu-title">عرض  السلايدر</span>
                                                </a>
                                            </li>
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('sliders.add') }}">
                                                    <span class="site-menu-title">إضافة سلايدر</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="dropdown site-menu-item has-sub">
                        <a data-toggle="dropdown" href="javascript:void(0)" data-dropdown-toggle="false">
                            <i class="site-menu-icon md-view-compact" aria-hidden="true"></i>
                            <span class="site-menu-title">أوقات التوصيل</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="site-menu-scroll-wrap is-list">
                                <div>
                                    <div>
                                        <ul class="site-menu-sub site-menu-normal-list">
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('time_working.view') }}">
                                                    <span class="site-menu-title">عرض  أوقات التوصيل</span>
                                                </a>
                                            </li>
                                            <li class="site-menu-item">
                                                <a class="animsition-link" href="{{ route('time_working.add') }}">
                                                    <span class="site-menu-title">إضافة وقت للتوصيل</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>



                    <li class="site-menu-item">
                        <a  href="{{ route('customer.view') }}">
                            <i class="site-menu-icon md-view-compact"></i>
                            <span class="site-menu-title">الزبائن</span>
                        </a>
                    </li>

                    <li class="site-menu-item">
                        <a  href="{{ route('orders.view') }}">
                            <i class="site-menu-icon md-view-compact"></i>
                            <span class="site-menu-title">الطلبيات</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </div>

</div>

<!-- Page -->
<div class="page">

    @yield('content')

    <div class='modal fade modal-fade-in-scale-up' id='myModal'  >
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    <h3></h3>
                </div>
                <div class='modal-body'>
                    <p></p>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='active_btn' class="btn btn-success waves-effect waves-classic">نعم</button>
                    <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">إلغاء</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class='modal fade modal-fade-in-scale-up' id='delModal' >
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    <h3></h3>
                </div>
                <div class='modal-body'>
                    <p></p>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='btnYes1' class="btn btn-success waves-effect waves-classic">نعم</button>
                    <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">إلغاء</button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class='modal fade modal-fade-in-scale-up' id='delAllModal' >
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    <h3></h3>
                </div>
                <div class='modal-body'>
                    <p></p>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='btnDeleteAll' class="btn btn-success waves-effect waves-classic">نعم</button>
                    <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">إلغاء</button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class='modal fade modal-fade-in-scale-up' id='ActivationAllModal' >
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    <h3></h3>
                </div>
                <div class='modal-body'>
                    <p></p>
                </div>
                <div class='modal-footer'>
                    <button type="button" id='btnActivationAll' class="btn btn-success waves-effect waves-classic">نعم</button>
                    <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">إلغاء</button>

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

</div>
<!-- End Page -->

<!-- Footer -->
<footer class="site-footer">
    <div class="site-footer-legal">© 2018 Pazar</div>
    <div class="site-footer-right">
        Crafted with <i class="red-600 icon md-favorite"></i> by <a href="#">Pazar</a>
    </div>
</footer>



<!-- Core  -->
<script src="{{ asset('global/vendor/babel-external-helpers/babel-external-helpers.js') }}"></script>
<script src="{{ asset('global/vendor/jquery/jquery.js') }}"></script>
<script src="{{ asset('global/vendor/popper-js/umd/popper.min.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap/bootstrap.js') }}"></script>
<script src="{{ asset('global/vendor/animsition/animsition.js') }}"></script>
<script src="{{ asset('global/vendor/mousewheel/jquery.mousewheel.js') }}"></script>
<script src="{{ asset('global/vendor/asscrollbar/jquery-asScrollbar.js') }}"></script>
<script src="{{ asset('global/vendor/asscrollable/jquery-asScrollable.js') }}"></script>
<script src="{{ asset('global/vendor/waves/waves.js') }}"></script>

<!-- Plugins -->
<script src="{{ asset('global/vendor/switchery/switchery.js') }}"></script>
<script src="{{ asset('global/vendor/intro-js/intro.js') }}"></script>
<script src="{{ asset('global/vendor/screenfull/screenfull.js') }}"></script>
<script src="{{ asset('global/vendor/slidepanel/jquery-slidePanel.js') }}"></script>
<script src="{{ asset('global/vendor/chartist/chartist.min.js') }}"></script>
<script src="{{ asset('global/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.js') }}"></script>
<script src="{{ asset('global/vendor/jvectormap/jquery-jvectormap.min.js') }}"></script>
<script src="{{ asset('global/vendor/jvectormap/maps/jquery-jvectormap-world-mill-en.js') }}"></script>
<script src="{{ asset('global/vendor/matchheight/jquery.matchHeight-min.js') }}"></script>
<script src="{{ asset('global/vendor/peity/jquery.peity.min.js') }}"></script>

<script src="{{ asset('global/vendor/datatables.net/jquery.dataTables.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons/dataTables.buttons.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons/buttons.html5.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons/buttons.flash.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons/buttons.print.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons/buttons.colVis.js') }}"></script>
<script src="{{ asset('global/vendor/datatables.net-buttons-bs4/buttons.bootstrap4.js') }}"></script>


<script src="{{ asset('global/vendor/blueimp-tmpl/tmpl.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-canvas-to-blob/canvas-to-blob.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-load-image/load-image.all.min.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-process.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-image.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-audio.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-video.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-validate.js') }}"></script>
<script src="{{ asset('global/vendor/blueimp-file-upload/jquery.fileupload-ui.js') }}"></script>
<script src="{{ asset('global/vendor/dropify/dropify.min.js') }}"></script>

<!-- Scripts -->
<script src="{{ asset('global/js/Component.js') }}"></script>
<script src="{{ asset('global/js/Plugin.js') }}"></script>
<script src="{{ asset('global/js/Base.js') }}"></script>
<script src="{{ asset('global/js/Config.js') }}"></script>

<script src="{{ asset('assets/js/Section/Menubar.js') }}"></script>
<script src="{{ asset('assets/js/Section/Sidebar.js') }}"></script>
<script src="{{ asset('assets/js/Section/PageAside.js') }}"></script>
<script src="{{ asset('assets/js/Plugin/menu.js') }}"></script>

<!-- Config -->
<script src="{{ asset('global/js/config/colors.js') }}"></script>
<script src="{{ asset('assets/js/config/tour.js') }}"></script>
<script>Config.set('assets', 'assets');</script>

<!-- Page -->
<script src="{{ asset('assets/js/Site.js') }}"></script>
<script src="{{ asset('global/js/Plugin/asscrollable.js') }}"></script>
<script src="{{ asset('global/js/Plugin/slidepanel.js') }}"></script>
<script src="{{ asset('global/js/Plugin/switchery.js') }}"></script>
<script src="{{ asset('global/js/Plugin/matchheight.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jvectormap.js') }}"></script>
<script src="{{ asset('global/js/Plugin/peity.js') }}"></script>
<script src="{{ asset('global/js/Plugin/datatables.js') }}"></script>
<script src="{{ asset('assets/examples/js/tables/datatable.js') }}"></script>



<script src="{{ asset('global/js/Plugin/dropify.js') }}"></script>
<script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-tokenfield/bootstrap-tokenfield.min.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-select/bootstrap-select.js') }}"></script>
<script src="{{ asset('global/vendor/icheck/icheck.min.js') }}"></script>
<script src="{{ asset('global/vendor/switchery/switchery.js') }}"></script>
<script src="{{ asset('global/vendor/asrange/jquery-asRange.min.js') }}"></script>
<script src="{{ asset('global/vendor/ionrangeslider/ion.rangeSlider.min.js') }}"></script>
<script src="{{ asset('global/vendor/asspinner/jquery-asSpinner.min.js') }}"></script>
<script src="{{ asset('global/vendor/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
<script src="{{ asset('global/vendor/ascolor/jquery-asColor.min.js') }}"></script>
<script src="{{ asset('global/vendor/asgradient/jquery-asGradient.min.js') }}"></script>
<script src="{{ asset('global/vendor/ascolorpicker/jquery-asColorPicker.min.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-maxlength/bootstrap-maxlength.js') }}"></script>
<script src="{{ asset('global/vendor/jquery-knob/jquery.knob.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-touchspin/bootstrap-touchspin.min.js') }}"></script>
<script src="{{ asset('global/vendor/jquery-labelauty/jquery-labelauty.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('global/vendor/timepicker/jquery.timepicker.min.js') }}"></script>
<script src="{{ asset('global/vendor/datepair/datepair.min.js') }}"></script>
<script src="{{ asset('global/vendor/datepair/jquery.datepair.min.js') }}"></script>
<script src="{{ asset('global/vendor/jquery-strength/password_strength.js') }}"></script>
<script src="{{ asset('global/vendor/jquery-strength/jquery-strength.min.js') }}"></script>
<script src="{{ asset('global/vendor/multi-select/jquery.multi-select.js') }}"></script>
<script src="{{ asset('global/vendor/typeahead-js/bloodhound.min.js') }}"></script>
<script src="{{ asset('global/vendor/typeahead-js/typeahead.jquery.min.js') }}"></script>
<script src="{{ asset('global/vendor/jquery-placeholder/jquery.placeholder.js') }}"></script>

<script src="{{ asset('assets/examples/js/forms/uploads.js') }}"></script>
<script src="{{ asset('global/js/Plugin/select2.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-tokenfield.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-tagsinput.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-select.js') }}"></script>
<script src="{{ asset('global/js/Plugin/icheck.js') }}"></script>
<script src="{{ asset('global/js/Plugin/switchery.js') }}"></script>
<script src="{{ asset('global/js/Plugin/asrange.js') }}"></script>
<script src="{{ asset('global/js/Plugin/ionrangeslider.js') }}"></script>
<script src="{{ asset('global/js/Plugin/asspinner.js') }}"></script>
<script src="{{ asset('global/js/Plugin/clockpicker.js') }}"></script>
<script src="{{ asset('global/js/Plugin/ascolorpicker.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-maxlength.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jquery-knob.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-touchspin.js') }}"></script>
<script src="{{ asset('global/js/Plugin/card.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jquery-labelauty.js') }}"></script>
<script src="{{ asset('global/js/Plugin/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jt-timepicker.js') }}"></script>
<script src="{{ asset('global/js/Plugin/datepair.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jquery-strength.js') }}"></script>
<script src="{{ asset('global/js/Plugin/multi-select.js') }}"></script>
<script src="{{ asset('global/js/Plugin/jquery-placeholder.js') }}"></script>
<script src="{{ asset('global/vendor/bootstrap-markdown/bootstrap-markdown.js') }}"></script>
<script src="{{ asset('global/vendor/marked/marked.js') }}"></script>
<script src="{{ asset('global/vendor/to-markdown/to-markdown.js') }}"></script>
<script src="{{ asset('assets/examples/js/forms/advanced.js') }}"></script>

<!-- CK Editor -->
<script src="https://cdn.ckeditor.com/4.7.3/full/ckeditor.js"></script>

<script>
    $(function () {
        /*CKEDITOR.replace( 'cke',{
            contentsLangDirection : 'rtl',
            language: 'en',
        });*/
        $('.cke').each( function () {
            CKEDITOR.replace( this.id,{
                contentsLangDirection : 'rtl',
                language: 'ar',
                contentsCss: "{{asset('assets/css/editor.css')}}')}}",
            });

        });
    });
</script>

<script src="{{ asset('assets/js/custom.js') }}"></script>
{{--<script src="{{asset('assets/js/upload.js')}}"></script>--}}

{{--<!--<script src="{{asset('assets/examples/js/dashboard/v1.js')}}"></script>-->--}}

<script src="https://js.pusher.com/4.3/pusher.min.js"></script>
<script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('149056c47a63054226b1', {
        cluster: 'mt1',
        forceTLS: true
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        var obj = JSON.parse(data.data);

        var count = parseInt($('#countNotify').text());

        $('#countNotify').text((count+1));

        $('#notfiyHtml').prepend("<a class=\"list-group-item dropdown-item\" href='https://pazarcp.com/demo/public/orders/items/"+obj.id+"' role=\"menuitem\">\n" +
            "                                        <div class=\"media\">\n" +
            "                                            <div class=\"pr-10\">\n" +
            "                                                <i class=\"icon wb-order bg-red-600 white icon-circle\" aria-hidden=\"true\"></i>\n" +
            "                                            </div>\n" +
            "                                            <div class=\"media-body\">\n" +
            "                                                <h6 class=\"media-heading\">\n" +
            "                                                    "+obj.title_ar+"\n" +
            "                                                </h6>\n" +
            "                                                <time class=\"media-meta\" >"+data.created_at+"</time>\n" +
            "                                            </div>\n" +
            "                                        </div>\n" +
            "                                    </a>"
        );

    });
</script>


<script>
    (function(document, window, $){
        'use strict';

        var Site = window.Site;
        $(document).ready(function(){
            Site.run();
        });
    })(document, window, jQuery);


    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ajaxStart(function(){
            $('.loading').css("display", "block");
        });

        $(document).ajaxComplete(function () {
            $('.loading').css("display", "none");
        });
    } );


</script>


@yield('js')



</body>
</html>
