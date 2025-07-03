@extends('layouts.master')
@section('title', 'Contact Us')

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
                            <h2>Contact Us</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="{{ route('feed') }}">Home </a></li>
                                <li>Contact</li>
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

        <!-- Contact section start -->
        <section class="contact-wrap pt-100">
            <div class="container">
                <div class="row justify-content-center pb-75">
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-item">
                            <span class="contact-icon">
                                <i class="flaticon-map"></i>
                            </span>
                            <div class="contact-info">
                                <h3>Our Location</h3>
                                <p>
                                    {{ siteSetting('address') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-item">
                            <span class="contact-icon">
                                <i class="flaticon-email-2"></i>
                            </span>
                            <div class="contact-info">
                                <h3>Email Us</h3>
                                <a href="mailto:{{ siteSetting('email') }}">{{ siteSetting('email') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-item">
                            <span class="contact-icon">
                                <i class="flaticon-phone-call"></i>
                            </span>
                            <div class="contact-info">
                                <h3>Call us</h3>
                                <a href="tel:{{ siteSetting('phone') }}">{{ siteSetting('phone') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <div class="comp-map pb-100">
                        @if ($siteSettings['google_map_link'])
                            @if (Str::contains($siteSettings['google_map_link'], '<iframe'))
                                {!! $siteSettings['google_map_link'] !!}
                            @else
                                <a href="{{ $siteSettings['google_map_link'] }}" target="_blank" rel="noopener noreferrer"
                                    class="btn btn-primary">
                                    <i class="bi bi-geo-alt-fill"></i> View On Google Maps
                                </a>
                            @endif
                        @else
                            <h3>No Map Link Found</h3>
                        @endif
                    </div>
                </div>
            </div>
            <div class="contact-form-area ptb-100 bg-albastor">
                <img src="img/contact-shape-1.png" alt="Image" class="contact-shape-one animationFramesTwo">
                <img src="img/contact-shape-2.png" alt="Image" class="contact-shape-two bounce">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-10 offset-xl-1 col-lg-10 offset-lg-1">
                            <div class="content-title style1 text-center mb-40">
                                <span>Send Us A Message</span>
                                <h2>Do You have Any Questions?</h2>
                            </div>
                            <div class="contact-form">
                                @include('common.alerts')
                                <form class="form-wrap" id="contactForm" action="{{ route('submit.contactForm') }}"
                                    method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="name" placeholder="Your Name*" id="name"
                                                    required data-error="Please enter your name"
                                                    value="{{ old('name') }}">
                                                <div class="help-block with-errors"></div>
                                                @error('name')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="email" name="email" id="email" required
                                                    placeholder="Your Email*" data-error="Please enter your email*"
                                                    value="{{ old('email') }}">
                                                <div class="help-block with-errors"></div>
                                                @error('email')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="number" name="phone" id="phone" required
                                                    placeholder="Phone Number*" data-error="Please enter your phone number"
                                                    value="{{ old('phone') }}">
                                                <div class="help-block with-errors"></div>
                                                @error('phone')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="subject" placeholder="Subject"
                                                    id="subject"
                                                    value="{{ old('subject') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group v1">
                                                <textarea name="message" id="message" placeholder="Your Message*" cols="30" rows="10" required
                                                    data-error="Please enter your message">{{ old('message') }}</textarea>
                                                <div class="help-block with-errors"></div>
                                                @error('message')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-center">
                                            <button type="submit" class="btn style1 w-100 d-block">Send Message</button>
                                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact section end -->

    </div>
    <!-- Content Wrapper End -->


@endsection
