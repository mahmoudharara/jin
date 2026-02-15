<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Jina Dashboard</title>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css" rel="stylesheet">

    <link rel="icon" href="favicon.ico"/>
    {{--<link rel="stylesheet" href="" integrity="sha512-+1C9xBCl0azgGjU6bIsATfB4XOQ0MSFduPs388NiyzwYt4nfelS72KSPSFZT338FjP7F3mMme2re8+gUJe2HZQ==" crossorigin="anonymous" />--}}
</head>
<body>
<script>
    let direction = (localStorage.getItem('language')) ? (localStorage.getItem('language') === 'ar' ? 'rtl' : 'ltr') : 'rtl';
    document.querySelector('body').setAttribute("dir", direction);
</script>
<noscript>
    <strong>
        We're sorry but gull-vue doesn't work properly without JavaScript
        enabled. Please enable it to continue.</strong>
</noscript>

<!-- built files will be auto injected -->

<div id="app"></div>


{{--<script src="{{ asset(mix('/js/manifest.js')) }}"></script>--}}
{{--<script src="{{ asset(mix('/js/vendor.js')) }}"></script>--}}

<script src="{{asset('/js/app.js') }}"></script>

</body>
</html>


