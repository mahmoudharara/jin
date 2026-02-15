<!DOCTYPE html>

<html dir="rtl" lang="ar">

<!-- begin::Head -->
<head>

    <!--begin::Base Path (base relative path for assets of this page) -->
    <base href="#">

    <!--end::Base Path -->
    <meta charset="utf-8"/>
    <title>{{ (isset($sub_title) ? $sub_title : 'لوحة التحكم ')}}</title>
    <link rel="shortcut icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">
    <meta name="description" content="Latest updates and statistic charts">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--begin::Fonts -->
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700"]
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>



    @include('panel.layouts.css')
</head>


<body
    class="kt-page--loading-enabled kt-page--loading kt-page--fixed kt-header--fixed kt-header--minimize-topbar kt-header-mobile--fixed kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-subheader--enabled kt-subheader--transparent kt-page--loading">
<!-- begin:: Header Mobile -->
<div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
    <div class="kt-header-mobile__brand">
        <a class="kt-header-mobile__logo" href="demo5/index.html">
            <img alt="Logo" src="./assets/media/logos/logo-5-sm.png"/>
        </a>
        <div class="kt-header-mobile__nav">
            <div class="dropdown">
                <button type="button" class="btn btn-icon" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="true">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                         height="24px" viewBox="0 0 24 24" version="1.1"
                         class="kt-svg-icon kt-svg-icon--md kt-svg-icon--success">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect id="bound" x="0" y="0" width="24" height="24"/>
                            <path
                                d="M15.9956071,6 L9,6 C7.34314575,6 6,7.34314575 6,9 L6,15.9956071 C4.70185442,15.9316381 4,15.1706419 4,13.8181818 L4,6.18181818 C4,4.76751186 4.76751186,4 6.18181818,4 L13.8181818,4 C15.1706419,4 15.9316381,4.70185442 15.9956071,6 Z"
                                id="Combined-Shape" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            <path
                                d="M10.1818182,8 L17.8181818,8 C19.2324881,8 20,8.76751186 20,10.1818182 L20,17.8181818 C20,19.2324881 19.2324881,20 17.8181818,20 L10.1818182,20 C8.76751186,20 8,19.2324881 8,17.8181818 L8,10.1818182 C8,8.76751186 8.76751186,8 10.1818182,8 Z"
                                id="Rectangle-19-Copy-3" fill="#000000"/>
                        </g>
                    </svg>
                </button>
                <div class="dropdown-menu dropdown-menu-fit dropdown-menu-md">
                    @include('panel.layouts.menue')
                </div>
            </div>
        </div>
    </div>
    <div class="kt-header-mobile__toolbar">
        <button class="kt-header-mobile__toolbar-toggler" id="kt_header_mobile_toggler"><span></span></button>
        <button class="kt-header-mobile__toolbar-topbar-toggler" id="kt_header_mobile_topbar_toggler"><i
                class="flaticon-more-1"></i></button>
    </div>
</div>



<div class="kt-grid kt-grid--hor kt-grid--root">
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper " id="kt_wrapper">

            <!-- begin:: Header -->
            @include('panel.layouts.header')

            <!-- begin:: Content -->
            @yield('main')

            <!-- begin:: Footer -->
{{--            @include('panel.layouts.footer');--}}


        </div>
    </div>
</div>


@include('panel.layouts.quick_header');


<div id="kt_scrolltop" class="kt-scrolltop">
    <i class="fa fa-arrow-up"></i>
</div>


@include('panel.layouts.scripts');

</body>
</html>
