@extends('layouts.master')

@section('title', 'Login')
@section('content')
    <div class="content-wrapper">

        <!-- Breadcrumb Start -->
        <div class="breadcrumb-wrap bg-spring">
            <img src="{{ asset('img/breadcrumb/br-shape-1.png') }}" alt="Image" class="br-shape-one xs-none">
            <img src="{{ asset('img/breadcrumb/br-shape-2.png') }}" alt="Image" class="br-shape-two xs-none">
            <img src="{{ asset('img/breadcrumb/br-shape-3.png') }}" alt="Image"
                class="br-shape-three moveHorizontal sm-none">
            <img src="{{ asset('img/breadcrumb/br-shape-4.png') }}" alt="Image"
                class="br-shape-four moveVertical sm-none">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-8 col-sm-8">
                        <div class="breadcrumb-title">
                            <h2>Login</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Login</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-4 xs-none">
                        <div class="breadcrumb-img">
                            <img src="{{ asset('img/breadcrumb/br-shape-5.png') }}" alt="Image"
                                class="br-shape-five animationFramesTwo">
                            <img src="{{ asset('img/breadcrumb/br-shape-6.png') }}" alt="Image"
                                class="br-shape-six bounce">
                            <img src="{{ asset('img/breadcrumb/breadcrumb-3.png') }}" alt="Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Account Section Start -->
        <section class="Login-wrap ptb-100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2 col-md-10 offset-md-1">
                        <div class="login-form-wrap">
                            <div class="login-header">
                                <h3>Login Here</h3>
                                <p>Welcome Back!! Login To Your Account</p>
                            </div>
                            <div class="login-form">

                                @include('common.alerts')

                                <div class="login-body">
                                    <form class="form-wrap" method="POST" action="{{ route('login.submit') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="email" name="email" type="text"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        value="{{ old('email') }}" placeholder="Username Or Email Address"
                                                        required>
                                                    @error('email')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="password" name="password" type="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        placeholder="Password" required>
                                                    @error('password')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                                {{-- Future use for Remember Me --}}
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-6 text-end mb-20">
                                                <a href="{{ route('resetPassword') }}" class="link style1">Forgot
                                                    Password?</a>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <button class="btn style1" type="submit">Login Now</button>
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-center">
                                                <p class="mb-0">Don’t Have an Account? <a class="link style1"
                                                        href="{{ route('get.register') }}">Create One</a></p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Account Section End -->

    </div>
@endsection
