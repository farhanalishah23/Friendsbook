@extends('layouts.master')

@section('title', 'Register')

@section('content')
    <!-- Content Wrapper Start -->
    <div class="content-wrapper">

        <!-- Breadcrumb Start -->
        <div class="breadcrumb-wrap bg-spring">
            <img src="img/breadcrumb/br-shape-1.png" alt="Image" class="br-shape-one xs-none">
            <img src="img/breadcrumb/br-shape-2.png" alt="Image" class="br-shape-two xs-none">
            <img src="img/breadcrumb/br-shape-3.png" alt="Image" class="br-shape-three moveHorizontal sm-none">
            <img src="img/breadcrumb/br-shape-4.png" alt="Image" class="br-shape-four moveVertical sm-none">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-8 col-sm-8">
                        <div class="breadcrumb-title">
                            <h2>Register</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="index.html">Home </a></li>
                                <li>Register</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-4 xs-none">
                        <div class="breadcrumb-img">
                            <img src="img/breadcrumb/br-shape-5.png" alt="Image"
                                class="br-shape-five animationFramesTwo">
                            <img src="img/breadcrumb/br-shape-6.png" alt="Image" class="br-shape-six bounce">
                            <img src="img/breadcrumb/breadcrumb-3.png" alt="Image">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Account Section start -->
        <section class="Login-wrap ptb-100">
            <div class="container">
                <div class="row ">
                    <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2 col-md-10 offset-md-1">

                        <div class="login-form-wrap">
                            <div class="login-header">
                                <h3>Register New Account</h3>
                                <p>Welcome!! Create A New Account</p>
                            </div>

                            <div class="login-form">
                                <div class="login-body">
                                    @include('common.alerts')

                                    <form class="form-wrap" action="{{ route('register.submit') }}" method="POST">
                                        @csrf

                                        <div class="row">
                                            {{-- Full name --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="name" name="name" type="text"
                                                        placeholder="Full Name" value="{{ old('name') }}" required>
                                                    @error('name')
                                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Phone --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="phone" name="phone" type="text" placeholder="Phone"
                                                        value="{{ old('phone') }}" required>
                                                    @error('phone')
                                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Email --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="email" name="email" type="email" placeholder="Email"
                                                        value="{{ old('email') }}" required>
                                                    @error('email')
                                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Password --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="password" name="password" type="password"
                                                        placeholder="Password" required>
                                                    @error('password')
                                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Confirm password --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <input id="password_confirmation" name="password_confirmation"
                                                        type="password" placeholder="Confirm Password" required>
                                                </div>
                                            </div>

                                            {{-- Terms --}}
                                            <div class="col-sm-12 col-12 mb-20">
                                                <div class="checkbox style3">
                                                    <input type="checkbox" id="terms" name="terms"
                                                        {{ old('terms') ? 'checked' : '' }} required>
                                                    <label for="terms">
                                                        I Agree with the <a class="link style1" href="#">Terms &amp;
                                                            conditions</a>
                                                    </label>
                                                </div>
                                                @error('terms')
                                                    <span class="text-danger d-block mt-1">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            {{-- Submit --}}
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <button class="btn style1">
                                                        Register Now
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <p class="mb-0">Have an Account?
                                                    <a class="link style1" href="{{ route('get.login') }}">Sign In</a>
                                                </p>
                                            </div>
                                        </div><!-- /.row -->
                                    </form>
                                </div><!-- /.login-body -->
                            </div><!-- /.login-form -->
                        </div><!-- /.login-form-wrap -->
                    </div>
                </div>
            </div>
        </section>
        <!-- Account Section end -->

    </div><!-- /.content-wrapper -->
@endsection
