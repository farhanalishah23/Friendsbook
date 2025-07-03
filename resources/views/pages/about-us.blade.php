@extends('layouts.master')
@section('title', 'About Us')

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
                            <h2>About Us</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('feed') }}">Home </a></li>
                                <li>About Us</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-4 xs-none">
                        <div class="breadcrumb-img">
                            <img src="img/breadcrumb/br-shape-5.png" alt="Image"
                                class="br-shape-five animationFramesTwo">
                            <img src="img/breadcrumb/br-shape-6.png" alt="Image" class="br-shape-six bounce">
                            <img src="img/breadcrumb/breadcrumb-1.png" alt="Image">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- About Section Start -->
        <section class="about-wrap style1 ptb-100">
            <div class="container">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img-wrap">
                            <img src="img/about/about-shape-1.png" alt="Image" class="about-shape-one bounce">
                            <img src="img/about/about-shape-2.png" alt="Image" class="about-shape-two moveHorizontal">
                            <img src="{{ getMediaUrl($aboutUs, 'section1_image', 'img/about/about-img-1.png') }}"
                                alt="Image" class="about-img">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <img src="img/about/about-shape-3.png" alt="Image" class="about-shape-three">
                            <div class="content-title style1">
                                <span>{{ $aboutContent?->section1_pre_title }}</span>
                                <h2>{{ $aboutContent?->section1_title }}</h2>
                                <p>{{ $aboutContent?->section1_description }}</p>
                            </div>
                            <ul class="content-feature-list style1 list-style">
                                @if ($aboutContent)
                                    @for ($i = 1; $i <= 3; $i++)
                                        <li><span><i
                                                    class="flaticon-tick"></i></span>{{ $aboutContent?->{'section1_line' . $i} }}
                                        </li>
                                    @endfor
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section End -->

        <!-- Service Section Start -->
        <section class="service-wrap bg-albastor pt-100 pb-75">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1">
                        <div class="section-title style1 text-center mb-40">
                            <span>{{ $aboutContent?->section2_pre_title }}</span>
                            <h2>{{ $aboutContent?->section2_title }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    @if ($aboutContent)
                        @for ($i = 1; $i <= 4; $i++)
                            <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
                                <div class="service-card style1">
                                    <span class="service-icon">
                                        <img src="{{ getMediaUrl($aboutUs, 'section2_card_icon_' . $i, 'img/service/service-icon-' . $i . '.png') }}"
                                            alt="Image">
                                    </span>
                                    <h3><a
                                            href="service-details.html">{{ $aboutContent?->{'section2_card_title' . $i} }}</a>
                                    </h3>
                                    <p>{{ $aboutContent?->{'section2_card_description' . $i} }}</p>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>
            </div>
        </section>
        <!-- Service Section End -->

        <!-- Online Shopping Section Start -->
        <section class="shopping-wrap ptb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12 order-lg-1 order-2">
                        <div class="shopping-content">
                            <img src="img/shopping/shopping-shape-1.png" alt="Image" class="shopping-shape-one">
                            <img src="img/shopping/shopping-shape-2.png" alt="Image" class="shopping-shape-two">
                            <div class="content-title style1 ">
                                <span>{{ $aboutContent?->section3_pre_title }}</span>
                                <h2>{{ $aboutContent?->section3_title }}</h2>
                                <p>{{ $aboutContent?->section3_description }}</p>
                            </div>
                            <ul class="content-feature-list list-style">
                                @if ($aboutContent)
                                    @for ($i = 1; $i <= 3; $i++)
                                        <li><i
                                                class="ri-check-double-line"></i>{{ $aboutContent?->{'section3_line' . $i} }}
                                        </li>
                                    @endfor
                                @endif

                            </ul>
                            <a href="{{ route('get.register') }}" class="btn style1">Signup Today</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 order-lg-2 order-1">
                        <div class="shopping-img-wrap">
                            <img src="{{ getMediaUrl($aboutUs, 'section3_image', 'img/shopping/shopping-1.png') }}"
                                alt="Image">
                            <img src="img/shopping/shopping-shape-3.png" alt="Image" class="shopping-shape-three">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Online Shopping Section End -->

        <!-- App Section Start -->
        <section class="app-wrap  ptb-100 bg-rock">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-8">
                        <div class="app-content sm-center">
                            <div class="content-title style2">
                                <h2>You Can Find All Things You Need In Our App</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 text-md-end sm-center">
                        <div class="app-btn">
                            <a href="https://play.google.com/store/apps" target="_blank"><img src="img/play-store.png"
                                    alt="Image"></a>
                            <a href="https://www.apple.com/app-store/" target="_blank"><img src="img/apple-store.png"
                                    alt="Image"></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- App Section End -->

        <!-- Goal Section Start -->
        <section class="goal-wrap ptb-100">
            <div class="container">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="goal-img-wrap">
                            <img src="img/goal/goal-shape-1.png" alt="Image" class="goal-shape-three">
                            <img src="img/goal/goal-shape-2.png" alt="Image" class="goal-shape-one">
                            <img src="img/goal/goal-shape-3.png" alt="Image" class="goal-shape-two">
                            <img src="{{ getMediaUrl($aboutUs, 'section4_image', 'img/goal/goal-1.jpg') }}"
                                alt="Image">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="goal-content">
                            <div class="content-title style1">
                                <span>{{ $aboutContent?->section4_pre_title }}</span>
                                <h2>{{ $aboutContent?->section4_title }}</h2>
                                <p>{{ $aboutContent?->section4_description }}</p>
                            </div>
                            <ul class="content-feature-list style1 list-style">
                                @if ($aboutContent)
                                    @for ($i = 1; $i <= 4; $i++)
                                        <li><span><i
                                                    class="flaticon-tick"></i></span>{{ $aboutContent?->{'section4_line' . $i} }}
                                        </li>
                                    @endfor
                                @endif

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Goal Section End -->



        <!-- Security Section Start -->
        <section class="security-wrap ptb-100">
            <div class="container">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6 col-12 order-lg-1 order-2">
                        <div class="security-content">
                            <div class="content-title style1">
                                <span>{{ $aboutContent?->section5_pre_title ?? '' }}</span>
                                <h2>{{ $aboutContent?->section5_title ?? '' }}</h2>
                                <p>{{ $aboutContent?->section5_description ?? '' }}</p>
                            </div>
                            <div class="feature-item-wrap">
                                @if ($aboutContent)
                                    @for ($i = 1; $i <= 2; $i++)
                                        <div class="feature-item">
                                            <div class="feature-icon">
                                                <img src="{{ getMediaUrl($aboutUs, 'section5_feature_icon' . $i, 'img/service/service-icon-' . $i . '.png') }}"
                                                    alt="Image">
                                            </div>
                                            <div class="feature-text">
                                                <h3>{{ $aboutContent?->{'section5_feature_title' . $i} ?? '' }}</h3>
                                                <p>{{ $aboutContent?->{'section5_feature_description' . $i} ?? '' }}</p>
                                            </div>
                                        </div>
                                    @endfor
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 order-lg-2 order-1">
                        <div class="security-img-wrap">
                            <img src="img/security/security-shape-1.png" alt="Image" class="security-shape-one">
                            <img src="img/security/security-shape-2.png" alt="Image" class="security-shape-two">
                            <img src="img/security/security-1.png" alt="Image">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Security Section End -->

    </div>
    <!-- Content Wrapper End -->

@endsection
