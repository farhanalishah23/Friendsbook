@extends('layouts.master')
@section('title', 'Home')



@section('content')
    <!-- Hero Section Start -->
    <section class="hero-wrap style3 bg-squeeze">
        <img src="img/hero/hero-shape-10.png" alt="Image" class="hero-shape-one">
        <img src="img/hero/hero-shape-15.png" alt="Image" class="hero-shape-two">
        <img src="img/hero/hero-shape-14.png" alt="Image" class="hero-shape-three">
        <img src="img/hero/hero-shape-11.png" alt="Image" class="hero-shape-four animationFramesTwo">
        <div class="hero-slider-one owl-carousel">
            @for ($i = 1; $i <= 3; $i++)
                <div class="hero-slide-item">
                    <div class="container">
                        <div class="row gx-5 align-items-center">
                            <div class="col-md-6">
                                <div class="hero-content" data-speed="0.10" data-revert="true">
                                    <span>{{ $homePageContent?->{'section1_slider' . $i . '_pre_title'} }}</span>
                                    <h1>{{ $homePageContent?->{'section1_slider' . $i . '_title'} }}</h1>
                                    <p>{{ $homePageContent?->{'section1_slider' . $i . '_description'} }}</p>
                                    <div class="hero-btn">
                                        <a href="{{ route('get.register') }}" class="btn style1">Get Started</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="hero-img-wrap">
                                    <img src="img/hero/hero-shape-13.png" alt="Image" class="hero-shape-five bounce">
                                    <img src="img/hero/hero-shape-12.png" alt="Image"
                                        class="hero-shape-six moveHorizontal">
                                    <img src="{{ getMediaUrl($homePage, 'section1_slider' . $i . '_image', 'img/hero/hero-slide-' . $i . '.png') }}"
                                        alt="Image" class="hero-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Service Charge calculator Start -->
    <div class="service-charge-wrap bg-stratos ptb-100">
        <div class="container">
            <form action="#" class="charge-form">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                            <label for="send_money">Your Send Money</label>
                            <input type="number" id="send_money" name="send_money" placeholder="Ex: $1000">
                            <select>
                                <option value="1">USD</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                            <label for="recieved_money">Recipient Gets</label>
                            <input type="number" id="recieved_money" name="recieved_money" placeholder="Ex: $1000">
                            <select>
                                <option value="1">USD</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="form-group form-btn">
                            <button type="button" class="btn style1 w-100 d-block">Get Estimation</button>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <p><span>{{ formatAmount($homePageContent?->section2_exchange_rate ?? 0) }}</span> Exchange Rate <span>{{ formatAmount($homePageContent?->section2_transition_fees ?? 0) }}</span> Transition Fees</p>
                        <p>By clicking continue, I am agree with <a href="{{ route('terms') }}" class="link style1">Terms
                                & Policy</a></p>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Service Charge calculator End -->

    <!-- Feature Section Start -->
    <section class="feature-wrap pt-100 pb-75">
        <div class="container">
            <div class="row justify-content-center">
                @if ($homePageContent)
                    @for ($i = 1; $i <= 3; $i++)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="feature-card style3">
                                <div class="feature-info">
                                    <div class="feature-title">
                                        <span><img
                                                src="{{ getMediaUrl($homePage, 'section3_card_icon' . $i, 'img/feature/feature-icon-' . $i . '.png') }}"
                                                alt="Image"></span>
                                        <h3>{{ $homePageContent?->{'section3_card_title' . $i} ?? '' }}</h3>
                                    </div>
                                    <p>{{ $homePageContent?->{'section3_card_description' . $i} ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endif
            </div>
        </div>
    </section>
    <!-- Feature Section End -->

    <!-- Why Choose Us Section Start -->
    <section class="why-choose-wrap style1 pb-100 bg-bunting">
        <div class="container">
            <div class="row gx-5 align-items-center">
                <div class="col-lg-6">
                    <div class="wh-img-wrap">
                        <img src="{{ getMediaUrl($homePage, 'section4_image', 'img/why-choose-us/wh-img-1.png') }}"
                            alt="Image">
                        <img class="wh-shape-one bounce" src="img/why-choose-us/wh-shape-1.png" alt="Image">
                        <img class="wh-shape-two animationFramesTwo" src="img/why-choose-us/wh-shape-2.png" alt="Image">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="wh-content">
                        <div class="content-title style1">
                            <span>{{ $homePageContent?->section4_pre_title ?? '' }}</span>
                            <h2>{{ $homePageContent?->section4_title ?? '' }}</h2>
                            <p>{{ $homePageContent?->section4_description ?? '' }}</p>
                        </div>
                        <div class="feature-item-wrap">
                            @if ($homePageContent)
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="feature-item">
                                        <span class="feature-icon d-flex align-items-center justify-content-center">
                                            <img src="{{ getMediaUrl($homePage, 'section4_feature_icon' . $i, 'img/feature/feature-icon-' . $i . '.png') }}"
                                                alt="Image" width="30">
                                        </span>
                                        <div class="feature-text">
                                            <h3>{{ $homePageContent?->{'section4_feature_title' . $i} ?? '' }}</h3>
                                            <p>{{ $homePageContent?->{'section4_feature_description' . $i} ?? '' }}</p>
                                        </div>
                                    </div>
                                @endfor
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Why Choose Us Section End -->

    <!-- Counter Section start -->
    <div class="counter-wrap">
        <div class="container">
            <div class="counter-card-wrap">
                <div class="counter-card">
                    <div class="counter-text">
                        <div class="counter-num">
                            <span class="odometer"
                                data-count="{{ numberFormat($homePageContent?->section5_happy_customers ?? 0) }}"></span>
                        </div>
                        <p>Happy Customers</p>
                    </div>
                </div>
                <div class="counter-card">
                    <div class="counter-text">
                        <div class="counter-num">
                            <span class="odometer"
                                data-count="{{ numberFormat($homePageContent?->section5_years_banking ?? 0) }}"></span>
                        </div>
                        <p>Years in Banking</p>
                    </div>
                </div>
                <div class="counter-card">
                    <div class="counter-text">
                        <div class="counter-num">
                            <span class="odometer"
                                data-count="{{ numberFormat($homePageContent?->section5_our_branches ?? 0) }}"></span>
                        </div>
                        <p>Our Branches</p>
                    </div>
                </div>
                <div class="counter-card">
                    <div class="counter-text">
                        <div class="counter-num">
                            <span class="odometer"
                                data-count="{{ numberFormat($homePageContent?->section5_projects ?? 0) }}"></span>
                        </div>
                        <p>Successful Projects</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Counter Section End -->

    <!-- Service Section Start -->
    <section class="service-wrap style3 ptb-100 bg-rock">
        <div class="container">
            <img src="img/service-shape-1.png" alt="Image" class="service-shape-one">
            <img src="img/service-shape-2.png" alt="Image" class="service-shape-two">
            <div class="section-title style1 text-center mb-40">
                <span>{{ $homePageContent?->section6_pre_title ?? '' }}</span>
                <h2 class="text-white">{{ $homePageContent?->section6_title ?? '' }}</h2>
            </div>
            <div class="row gx-5 align-items-center">
                @if ($homePageContent)
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="col-md-6">
                            <div class="service-card style3">
                                <span class="service-icon">
                                    <img src="{{ getMediaUrl($homePage, 'section6_card_icon' . $i, 'img/feature/feature-icon-' . $i . '.png') }}"
                                        alt="Image">
                                </span>
                                <div class="service-info">
                                    <h3><a
                                            href="service-details.html">{{ $homePageContent?->{'section6_card_title' . $i} ?? '' }}</a>
                                    </h3>
                                    <p>{{ $homePageContent?->{'section6_card_description' . $i} ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endif
            </div>
            {{-- <div class="text-center mt-20">
                <a href="service-one.html" class="btn style1">View All Services</a>
            </div> --}}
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
                            <span>{{ $homePageContent?->section7_pre_title ?? '' }}</span>
                            <h2>{{ $homePageContent?->section7_title ?? '' }}</h2>
                            <p>{{ $homePageContent?->section7_description ?? '' }}</p>
                        </div>
                        <ul class="content-feature-list list-style">
                            @if ($homePageContent)
                                @for ($i = 1; $i <= 3; $i++)
                                    <li><i
                                            class="ri-check-double-line"></i>{{ $homePageContent?->{'section7_line' . $i} ?? '' }}
                                    </li>
                                @endfor
                            @endif

                        </ul>
                        <a href="{{ route('get.register') }}" class="btn style1">Signup Today</a>
                    </div>
                </div>
                <div class="col-lg-6 col-12 order-lg-2 order-1">
                    <div class="shopping-img-wrap">
                        <img src="{{ getMediaUrl($homePage, 'section7_image', 'img/shopping/shopping-1.png') }}"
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
                        <img src="{{ getMediaUrl($homePage, 'section8_image', 'img/goal/goal-1.jpg') }}" alt="Image">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="goal-content">
                        <div class="content-title style1">
                            <span>{{ $homePageContent?->section8_pre_title ?? '' }}</span>
                            <h2>{{ $homePageContent?->section8_title ?? '' }}</h2>
                            <p>{{ $homePageContent?->section8_description ?? '' }}</p>
                        </div>
                        <ul class="content-feature-list style1 list-style">
                            @if ($homePageContent)
                                @for ($i = 1; $i <= 4; $i++)
                                    <li><span><i
                                                class="flaticon-tick"></i></span>{{ $homePageContent?->{'section8_line' . $i} ?? '' }}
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
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#send_money').on('input', function () {
            $('#recieved_money').val($(this).val());
        });
    });
</script>
@endpush
