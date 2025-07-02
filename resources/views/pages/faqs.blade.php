@extends('layouts.master')
@section('title', 'FAQs')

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
                            <h2>Frequently Asked Questions</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('home') }}">Home </a></li>
                                <li>FAQ</li>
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

        <!-- FAQ Section Start -->
        <section class="faq-wrap ptb-100">
            <div class="container">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="faq-img-wrap">
                            <img src="img/faq-1.jpg" alt="Image">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="accordion style2" id="accordionExample">

                            @forelse ($faqs as $index => $faq)
                                @php
                                    $isFirst = $index === 0;
                                    $headingId = 'heading' . $index;
                                    $collapseId = 'collapse' . $index;
                                @endphp
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="{{ $headingId }}">
                                        <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }}" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}"
                                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                            aria-controls="{{ $collapseId }}">
                                            <span>
                                                <i class="ri-arrow-down-s-line plus"></i>
                                                <i class="ri-arrow-up-s-line minus"></i>
                                            </span>
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="{{ $collapseId }}"
                                        class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                        aria-labelledby="{{ $headingId }}"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="single-product-text">
                                                <p>{{ $faq->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h4 class="text-center">No data available</h4>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ Section End -->

    </div>
    <!-- Content Wrapper End -->

@endsection
