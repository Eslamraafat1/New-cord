<!DOCTYPE html>
<html lang="en" class="loading">

<!-- BEGIN : Head-->
<head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Apex admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Apex admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <title>@yield('title')</title>
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/admin/img/ico/apple-icon-60.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/admin/img/ico/apple-icon-76.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/admin/img/ico/apple-icon-120.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/admin/img/ico/apple-icon-152.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/admin/img/ico/favicon.ico') }}">
    <link rel="shortcut icon" type="image/png" href="{{ $settings['fav_image'] ?? '-'  }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,700,900|Montserrat:300,400,500,600,700,800,900" rel="stylesheet">
    
    <!-- BEGIN VENDOR CSS-->
    <!-- font icons-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/fonts/feather/style.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/fonts/simple-line-icons/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/fonts/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/perfect-scrollbar.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/prism.min.css') }}">
    <!-- END VENDOR CSS-->
    <!-- BEGIN APEX CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/app.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/custom.css') }}">
    <!-- END APEX CSS-->
    
    <style>
        .app-sidebar[data-background-color="man-of-steel"] .sidebar-background:after, .off-canvas-sidebar[data-background-color="man-of-steel"] .sidebar-background:after {
            background-image: linear-gradient(45deg, #3e623c, #061161) !important;
            background-repeat: repeat-x !important;
            opacity: 0.9;
        }
    </style>

    @stack('styles')
</head>

<!-- END : Head-->

<!-- BEGIN : Body-->
<body data-col="2-columns" class=" 2-columns ">

<div class="wrapper">

    <!-- BEGIN :: sidebar section -->
    @include('dashboard.layouts.particles.sidebar')
    <!-- END :: sidebar section -->

    <!-- BEGIN :: navbar section -->
    @include('dashboard.layouts.particles.navbar')
    <!-- END :: navbar section -->

    <div class="main-panel">
        <!-- BEGIN : Main Content-->
        @yield('content')
        <!-- END : End Main Content-->

        <!-- BEGIN : Footer-->
        <footer class="footer footer-static footer-light">
            <!---<p class="clearfix text-muted text-sm-center px-2"><span>Copyright  &copy; 2019 <a href="https://themeforest.net/user/pixinvent/portfolio?ref=pixinvent" id="pixinventLink" target="_blank" class="text-bold-800 primary darken-2">PIXINVENT </a>, All rights reserved. </span></p>-->
        </footer>
        <!-- End : Footer-->
    </div>
</div>

<!-- BEGIN VENDOR JS-->
<script src="{{ asset('assets/admin/vendors/js/core/jquery-3.2.1.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/core/bootstrap.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/perfect-scrollbar.jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/prism.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/jquery.matchHeight-min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/screenfull.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/vendors/js/pace/pace.min.js') }}" type="text/javascript"></script>
<!-- BEGIN VENDOR JS-->

<!-- BEGIN APEX JS-->
<script src="{{ asset('assets/admin/js/app-sidebar.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/js/notification-sidebar.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/admin/js/customizer.js') }}" type="text/javascript"></script>
<!-- END APEX JS-->

<!-- BEGIN PAGE LEVEL JS-->
<script src="{{ asset('assets/admin/js/inbox.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL JS-->

@stack('js')
@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/34.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
</script>
@endpush
</body>
<!-- END : Body-->
</html>
