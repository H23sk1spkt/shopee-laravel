<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','Dashboard')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/dist/css/bootstrap.min.css') }}">

    <!-- Chart -->
    <link rel="stylesheet" href="{{ asset('assets/libs/chartist/dist/chartist.min.css') }}">

    <!-- Main Style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/style.min.css') }}">

    @stack('css')

</head>

<body>

    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper"
        data-layout="vertical"
        data-navbarbg="skin6"
        data-sidebartype="full"
        data-sidebar-position="fixed"
        data-header-position="fixed"
        data-boxed-layout="full">

        @include('admin.layouts.header')
        @include('admin.layouts.left-sidebar')
        @yield('content')

    </div>

    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>

    <script src="{{ asset('assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>

    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>

    <script src="{{ asset('assets/extra-libs/sparkline/sparkline.js') }}"></script>

    <script src="{{ asset('admin/dist/js/waves.js') }}"></script>

    <script src="{{ asset('admin/dist/js/sidebarmenu.js') }}"></script>

    <script src="{{ asset('admin/dist/js/custom.min.js') }}"></script>

    <script src="{{ asset('assets/libs/chartist/dist/chartist.min.js') }}"></script>

    <script src="{{ asset('assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js') }}"></script>

    @stack('js')

</body>

</html>