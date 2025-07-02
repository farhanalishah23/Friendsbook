@extends('layouts.master')
@section('title', 'Privacy Policy')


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
                            <h2>Privacy Policy</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="index.html">Home </a></li>
                                <li>Privacy Policy</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-4 xs-none">
                        <div class="breadcrumb-img">
                            <img src="img/breadcrumb/br-shape-5.png" alt="Image"
                                class="br-shape-five animationFramesTwo">
                            <img src="img/breadcrumb/br-shape-6.png" alt="Image" class="br-shape-six bounce">
                            <img src="img/breadcrumb/breadcrumb-2.png" alt="Image">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Privacy Policy Section start -->
        <section class="terms-wrap pt-100 pb-100">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        @if (isset($privacy))
                            {!! siteSetting('privacy') !!}
                        @else
                            <h4 class="text-center">No privacy policy found.</h4>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- Privacy Policy Section end -->

    </div>
    <!-- Content Wrapper End -->

@endsection
