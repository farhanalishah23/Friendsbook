<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title>Bank App - @yield('title')</title>
    <meta name="title" content="Bank App Thailand - Fast Top-Up & Secure Withdrawals">
    <meta name="description"
        content="Bank App is a trusted fintech solution in Thailand, allowing users to top up, get admin approval, and securely withdraw funds. Fast, simple, and secure money management.">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Bank App Thailand - Fast Top-Up & Secure Withdrawals">
    <meta property="og:description"
        content="Manage your money smartly with Bank App. Top-up funds, wait for admin approval, and withdraw securely. Join thousands of users across Thailand.">
    <meta property="og:image" content="{{ asset('images/seo-thumbnail.jpg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="Bank App Thailand - Fast Top-Up & Secure Withdrawals">
    <meta name="twitter:description"
        content="Thailand's simple and secure money management platform. Top-up, approval, and withdrawals made easy with Bank App.">
    <meta name="twitter:image" content="{{ asset('images/seo-thumbnail.jpg') }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/png">

    <!-- Robots -->
    <meta name="robots" content="index, follow">


    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('includes.styles')
    @stack('styles')
</head>

<body>
    <div id="global-loader"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.7); z-index: 9999; text-align: center; padding-top: 340px;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            {{-- <span class="sr-only">Loading...</span> --}}
        </div>
    </div>
    <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <!-- Theme Switcher Start -->
    {{-- <div class="switch-theme-mode">
        <label id="switch" class="switch">
            <input type="checkbox" onchange="toggleTheme()" id="slider">
            <span class="slider round"></span>
        </label>
    </div> --}}
    <!-- Theme Switcher End -->
    <div class="page-wrapper">
        @include('includes.header')
        @yield('content')
        @include('includes.footer')
    </div>

    <!-- Back-to-top button Start -->
    <a href="javascript:void(0)" class="back-to-top bounce"><i class="ri-arrow-up-s-line"></i></a>
    <!-- Back-to-top button End -->

    @include('includes.scripts')
    @stack('scripts')
</body>

</html>
