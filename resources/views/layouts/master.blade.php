<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title>{{ env('APP_NAME', 'Vibetrendx') }} - @yield('title')</title>
    <meta name="title" content="Vibetrendx - Share Vibes, Post Ads & Connect Instantly">
    <meta name="description"
        content="Vibetrendx is your modern social and marketplace platform. Post updates, share ads, chat with friends, and discover trending vibes across the network.">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Vibetrendx - Share Vibes, Post Ads & Connect Instantly">
    <meta property="og:description"
        content="Discover a new way to socialize and promote your brand. Post like Facebook, list your ads, and chat securely on Vibetrendx.">
    <meta property="og:image" content="{{ asset('images/seo-thumbnail.jpg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="Vibetrendx - Share Vibes, Post Ads & Connect Instantly">
    <meta name="twitter:description"
        content="Vibetrendx is your go-to platform for sharing thoughts, ads, and chats — all in one place.">
    <meta name="twitter:image" content="{{ asset('images/seo-thumbnail.jpg') }}">

    <!-- Favicon -->
    <link href="{{ asset('assets/images/favicon.png') }}" rel="icon" type="image/png">

    <!-- Robots -->
    <meta name="robots" content="index, follow">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('includes.styles')
    @stack('styles')
</head>

<body>
    {{-- <div id="global-loader"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.7); z-index: 9999; text-align: center; padding-top: 340px;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        </div>
    </div> --}}

    <!-- Main Content -->
    <div id="wrapper">
        @include('includes.header')
       

        @include('includes.sidebar')
        @yield('content')
    </div>

    @if (!Route::is('messages*'))
        @include('includes.chatbox')
    @endif

    @include('includes.post-review-modal')
    {{-- @include('includes.create-post') --}}
    @include('includes.create-story')


    @include('includes.scripts')
    @stack('scripts')
</body>

</html>
