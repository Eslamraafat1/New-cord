<!DOCTYPE html>
@php($lang = app('translator')->getLocale())
<html lang="{{ $lang }}" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Cord Dashboard</title>
    <link rel="shortcut icon" type="image/png" href="{{ $settings['fav_image'] ?? '' }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/fonts/feather/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/fonts/simple-line-icons/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/fonts/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/modern/admin.css') }}?v={{ @filemtime(public_path('assets/admin/modern/admin.css')) }}">
</head>
<body class="adm @yield('body-class')">
    @include('dashboard.layouts.particles.sidebar')
    <div class="adm-main">
        @include('dashboard.layouts.particles.navbar')
        @yield('content')
    </div>

    <script src="{{ asset('assets/admin/vendors/js/core/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/modern/admin.js') }}?v={{ @filemtime(public_path('assets/admin/modern/admin.js')) }}"></script>
    @stack('js')
</body>
</html>
