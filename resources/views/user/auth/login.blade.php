@extends('layouts.auth')
@section('title', 'Login')

@section('content')

    <div class="sm:flex">

        <div
            class="relative lg:w-[580px] md:w-96 w-full p-10 min-h-screen bg-white shadow-xl flex items-center pt-10 dark:bg-slate-900 z-10">

            <div class="w-full lg:max-w-sm mx-auto space-y-10"
                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">

                <!-- logo image -->
                <a href="#">
                    <img src="{{ asset('assets/images/logo.png') }}" class="w-28 absolute top-10 left-10 dark:hidden"
                        alt="">
                </a>
                <a href="#">
                    <img src="{{ asset('assets/images/logo-light.png') }}"
                        class="w-28 absolute top-10 left-10 hidden dark:!block" alt="">
                </a>

                <!-- title -->
                <div>
                    <h2 class="text-2xl font-semibold mb-1.5"> Sign in to your account </h2>
                    <p class="text-sm text-gray-700 font-normal">
                        If you haven’t signed up yet.
                        <a href="{{ route('get.register') }}" class="text-blue-700">Register here!</a>
                    </p>
                </div>

                <!-- alerts -->
                @include('common.alerts')

                <!-- validation errors -->
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded text-sm mb-4">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- form -->
                <form method="POST" action="{{ route('login.submit') }}"
                    class="space-y-7 text-sm text-black font-medium dark:text-white"
                    uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email">Email address</label>
                        <div class="mt-2.5">
                            <input id="email" name="email" type="email" placeholder="Email" required
                                value="{{ old('email') }}"
                                class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200
                                       dark:!border-slate-800 dark:!bg-white/5">
                            @error('email')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password">Password</label>
                        <div class="mt-2.5">
                            <input id="password" name="password" type="password" placeholder="***" required
                                class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200
                                       dark:!border-slate-800 dark:!bg-white/5">
                            @error('password')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <input id="rememberme" name="remember" type="checkbox">
                            <label for="rememberme" class="font-normal">Remember me</label>
                        </div>
                        <a href="#" class="text-blue-700">Forgot password?</a>
                    </div>

                    <!-- Submit -->
                    <div>
                        <button type="submit" class="button bg-primary text-white w-full">Sign in</button>
                    </div>

                    <!-- Social -->
                    <div class="text-center flex items-center gap-6 mt-6">
                        <hr class="flex-1 border-slate-200 dark:border-slate-800">
                        Or continue with
                        <hr class="flex-1 border-slate-200 dark:border-slate-800">
                    </div>

                    <div class="flex gap-2 mt-4"
                        uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 400; repeat: true">
                        <a href="{{ route('auth.google') }}"
                            class="button flex-1 flex items-center gap-2 bg-red-600 text-white text-sm">
                            <ion-icon name="logo-google" class="text-lg"></ion-icon> Google
                        </a>

                    </div>
                </form>
            </div>
        </div>

        <!-- Image Slider -->
        <div class="flex-1 relative bg-primary max-md:hidden">
            <div class="relative w-full h-full" tabindex="-1" uk-slideshow="animation: slide; autoplay: true">
                <ul class="uk-slideshow-items w-full h-full">
                    <li class="w-full">
                        <img src="{{ asset('assets/images/post/img-3.jpg') }}" alt=""
                            class="w-full h-full object-cover uk-animation-kenburns uk-animation-reverse uk-transform-origin-center-left">
                        <div class="absolute bottom-0 w-full uk-transition-slide-bottom-small z-10">
                            <div class="max-w-xl w-full mx-auto pb-32 px-5 z-30 relative"
                                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                                <img class="w-12" src="{{ asset('assets/images/logo-icon.png') }}" alt="logo">
                                <h4 class="!text-white text-2xl font-semibold mt-7">Connect With Friends</h4>
                                <p class="!text-white text-lg mt-7 leading-8">Keep your friends updated with what’s
                                    happening in your life.</p>
                            </div>
                        </div>
                        <div class="w-full h-96 bg-gradient-to-t from-black absolute bottom-0 left-0"></div>
                    </li>
                    <li class="w-full">
                        <img src="{{ asset('assets/images/post/img-2.jpg') }}" alt=""
                            class="w-full h-full object-cover uk-animation-kenburns uk-animation-reverse uk-transform-origin-center-left">
                        <div class="absolute bottom-0 w-full uk-transition-slide-bottom-small z-10">
                            <div class="max-w-xl w-full mx-auto pb-32 px-5 z-30 relative"
                                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                                <img class="w-12" src="{{ asset('assets/images/logo-icon.png') }}" alt="logo">
                                <h4 class="!text-white text-2xl font-semibold mt-7">Connect With Friends</h4>
                                <p class="!text-white text-lg mt-7 leading-8">Stay connected with the people who matter
                                    most.</p>
                            </div>
                        </div>
                        <div class="w-full h-96 bg-gradient-to-t from-black absolute bottom-0 left-0"></div>
                    </li>
                </ul>
                <div class="flex justify-center">
                    <ul class="inline-flex flex-wrap justify-center absolute bottom-8 gap-1.5 uk-dotnav uk-slideshow-nav">
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
