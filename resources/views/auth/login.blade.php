{{--
{{--
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-sm-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                <a class="btn btn-link" href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
--}}

<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap material admin template">
    <meta name="author" content="">

    <title>Login | Pazar</title>

    <link rel="shortcut icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('new_favicon.ico') }}" type="image/x-icon">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{asset('global/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('global/css/bootstrap-extend.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/site.min.css')}}">

    <!-- Plugins -->
{{--    <link rel="stylesheet" href="{{asset('global/vendor/animsition/animsition.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/asscrollable/asScrollable.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/switchery/switchery.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/intro-js/introjs.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/slidepanel/slidePanel.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/flag-icon-css/flag-icon.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/vendor/waves/waves.css')}}">--}}
    <link rel="stylesheet" href="{{asset('assets/examples/css/pages/login.css')}}">


    <!-- Fonts -->
{{--    <link rel="stylesheet" href="{{asset('global/fonts/material-design/material-design.min.css')}}">--}}
{{--    <link rel="stylesheet" href="{{asset('global/fonts/brand-icons/brand-icons.min.css')}}">--}}
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>

    <!-- Bootstrap RTl for directions -->

    <!-- custom RTl for directions -->




    <!--[if lt IE 9]>
    <script src="{{ asset('global/vendor/html5shiv/html5shiv.min.js')}}"></script>
    <![endif]-->

    <!--[if lt IE 10]>
    <script src="{{ asset('global/vendor/media-match/media.match.min.js')}}"></script>
    <script src="{{ asset('global/vendor/respond/respond.min.js')}}"></script>
    <![endif]-->

    <!-- Scripts -->
    <script src="{{ asset('global/vendor/breakpoints/breakpoints.js')}}"></script>
    <script>
        Breakpoints();
    </script>

<style>
@import url('https://fonts.googleapis.com/css?family=Cairo');

*{
font-family: 'Cairo', sans-serif;
}

.layout-full .page,
.page-dark.layout-full::after,
.page-login:before{
    background: #f7f7f7;
}

.page-login .form-control{
color: #fdbc00 !important;
border: 2px solid #19c8e7 !important;
border-radius: 5px !important;
background: #FFF !important;
}

.btn-primary{
background: #19c8e7 !important;
border: 2px solid #19c8e7 !important;
}

.page-copyright-inverse{
display: none

}

.page-content{
    margin-top: 0px;
}
</style>
</head>
<body class="animsition page-login layout-full page-dark">
<!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->


<!-- Page -->
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle">
        <div class="brand">
            <img class="brand-img" style="width: 369px; height: 260px" src="{{asset('logo.png')}}" alt="...">
            <?php /* <h2 class="brand-text">Pazar</h2> */ ?>
        </div>
        <?php /* <p>تسجيل الدخول للوحة التحكم</p> */ ?>
        @if (count($errors) > 0)
            <ol>
                @if ($errors->has('email'))
                    <li>{{$errors->first('email')}}</li>
                @endif
                @if ($errors->has('password'))
                    <li>{{$errors->first('password')}}</li>
                @endif

            </ol>
        @endif
        <form method="post" action="{{ route('panel.login') }}">
            @csrf
            <div class="form-group form-material floating" data-plugin="formMaterial">
                <input type="email" class="form-control empty text-center" id="inputEmail" name="email" placeholder="User Name">
                <?php /* <label class="floating-label" for="inputEmail">البريد الالكتروني</label> */ ?>
            </div>
            <div class="form-group form-material floating" data-plugin="formMaterial">
                <input type="password" class="form-control empty text-center" id="inputPassword" name="password" placeholder="Password">
                <?php /* <label class="floating-label" for="inputPassword">كلمة المرور</label> */ ?>
            </div>
            <button type="submit"  class="btn btn-primary" style="padding: 8px 35px">Login</button>
        </form>

        <footer class="page-copyright page-copyright-inverse">
            <div class="site-footer-legal">© 2018 </div>
            <div class="site-footer-right">
                Crafted with <i class="red-600 icon md-favorite"></i> by Pazar team</a>
            </div>
        </footer>
        <!-- Footer -->

    </div>
</div>
<!-- End Page -->


<!-- Core  -->
{{--<script src="{{ asset('global/vendor/babel-external-helpers/babel-external-helpers.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/jquery/jquery.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/popper-js/umd/popper.min.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/bootstrap/bootstrap.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/animsition/animsition.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/mousewheel/jquery.mousewheel.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/asscrollbar/jquery-asScrollbar.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/asscrollable/jquery-asScrollable.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/waves/waves.js')}}"></script>--}}

{{--<!-- Plugins -->--}}
{{--<script src="{{ asset('global/vendor/switchery/switchery.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/intro-js/intro.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/screenfull/screenfull.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/slidepanel/jquery-slidePanel.js')}}"></script>--}}
{{--<script src="{{ asset('global/vendor/jquery-placeholder/jquery.placeholder.js')}}"></script>--}}

{{--<!-- Scripts -->--}}
{{--<script src="{{ asset('global/js/Component.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Base.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Config.js')}}"></script>--}}

{{--<script src="{{ asset('assets/js/Section/Menubar.js')}}"></script>--}}
{{--<script src="{{ asset('assets/js/Section/Sidebar.js')}}"></script>--}}
{{--<script src="{{ asset('assets/js/Section/PageAside.js')}}"></script>--}}
{{--<script src="{{ asset('assets/js/Plugin/menu.js')}}"></script>--}}

{{--<!-- Config -->--}}
{{--<script src="{{ asset('global/js/config/colors.js')}}"></script>--}}
{{--<script src="{{ asset('assets/js/config/tour.js')}}"></script>--}}
{{--<script>Config.set('assets', 'assets');</script>--}}

{{--<!-- Page -->--}}
{{--<script src="{{ asset('assets/js/Site.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin/asscrollable.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin/slidepanel.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin/switchery.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin/jquery-placeholder.js')}}"></script>--}}
{{--<script src="{{ asset('global/js/Plugin/material.js')}}"></script>--}}

<script>
    (function(document, window, $){
        'use strict';

        var Site = window.Site;
        $(document).ready(function(){
            Site.run();
        });
    })(document, window, jQuery);
</script>

</body>
</html>
