<link rel="shortcut icon" href="{{asset('favicon.ico')}}" />

<!--begin:: Global Mandatory Vendors -->
<link href="{{asset('panel/css/perfect-scrollbar.rtl.css')}}" rel="stylesheet" type="text/css" />
<!--begin::Global Theme Styles(used by all pages) -->

<!--end::Global Theme Styles -->
<link href="https://fonts.googleapis.com/css?family=Cairo" rel="stylesheet">

<!--begin::Layout Skins(used by all pages) -->
<link href="{{asset('panel/css/line-awesome/css/line-awesome.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/flaticon/flaticon.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/flaticon2/flaticon.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/@fortawesome/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/bootstrap-select.rtl.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ asset('panel/css/toastr.css') }}" rel="stylesheet" type="text/css" />

@stack('panel_css')

<link href="{{asset('panel/css/style.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/style.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/bootstrap-datepicker3.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('panel/css/dark.css')}}" rel="stylesheet" type="text/css" />

<style>
    .container-portlet.mt-4 {
        padding: 0 4%;
    }
    .modal-backdrop {
        position: absolute;
        top: 0;
        right: 0;
        z-index: 1040;
        width: 100vw;
        height: 0vh !important;
        background-color: #000;
    }

     .kt-notification .kt-notification__item .kt-notification__item-details .kt-notification__item-title {
         -webkit-transition: color 0.3s ease;
         transition: color 0.3s ease;
         font-size: 1.2rem;
         font-weight: 400;
         color: #6c7293;
         margin: 8px;
     }
    @media (min-width: 1025px){
        .kt-header-menu .kt-menu__nav > .kt-menu__item > .kt-menu__link .kt-menu__link-text{
            font-weight: 600
        }
    }
    @media (min-width: 1025px){
        .kt-header .kt-header__top {
            height: 70px
        }
    }

    .form-control-sm {
        height: calc(2.5em + 1rem + 3px);
    }
    .form-control {

        height: calc(1.5em + 1.3rem + 3px);
    }
   .btn.btn-clean .fa-times-circle{
        color: red;!important;
    }
</style>
<!--end::Layout Skins -->
