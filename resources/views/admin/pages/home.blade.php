@extends('admin.layouts.master')

@section('title', 'Manage Home Page')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center my-2">Home Page</h1>
        @include('admin.common.alerts')

        <form action="{{ route('admin.updateHomePage') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card shadow-sm my-4">
                <div class="card-header d-flex justify-content-between">
                    <h4>Content</h4>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
                <div class="card-body">
                    <section id="section-1">
                        <div class="container">
                            <h3 class="mb-4">Section 1</h3>
                            @for ($i = 1; $i <= 3; $i++)
                                <h4 class="my-3 text-center">Slider {{ $i }}</h4>
                                <div class="row g-4">
                                    {{-- Image --}}
                                    <div class="col-md-6">
                                        <label for="section1_slider{{ $i }}_image" class="form-label">Upload
                                            Image</label>
                                        <input type="file" class="form-control"
                                            @error('section1_slider{{ $i }}_image') is-invalid @enderror
                                            name="section1_slider{{ $i }}_image"
                                            id="section1_slider{{ $i }}_image" accept="image/*">
                                        @error('section1_slider{{ $i }}_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Existing image --}}
                                    <div class="col-md-6">
                                        <img src="{{ getMediaUrl($homePage, "section1_slider{$i}_image", "img/hero/hero-slide-{$i}.png") }}"
                                            alt="Image" class="img-fluid" width="200">
                                    </div>

                                    {{-- Pre‑title --}}
                                    <div class="col-md-6 mt-2">
                                        <label for="section1_slider{{ $i }}_pre_title" class="form-label">Pre
                                            Title</label>
                                        <input type="text"
                                            class="form-control @error("section1_slider{$i}_pre_title") is-invalid @enderror"
                                            name="section1_slider{{ $i }}_pre_title"
                                            id="section1_slider{{ $i }}_pre_title"
                                            value="{{ $homePageSettings?->{"section1_slider{$i}_pre_title"} }}">
                                        @error("section1_slider{$i}_pre_title")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Main title --}}
                                    <div class="col-md-6 mt-2">
                                        <label for="section1_slider{{ $i }}_title" class="form-label">Main
                                            Title</label>
                                        <input type="text"
                                            class="form-control @error("section1_slider{$i}_title") is-invalid @enderror"
                                            name="section1_slider{{ $i }}_title"
                                            id="section1_slider{{ $i }}_title"
                                            value="{{ $homePageSettings?->{"section1_slider{$i}_title"} }}">
                                        @error("section1_slider{$i}_title")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-md-12 mt-2">
                                        <label for="section1_slider{{ $i }}_description"
                                            class="form-label">Description</label>
                                        <textarea rows="4" class="form-control @error("section1_slider{$i}_description") is-invalid @enderror"
                                            name="section1_slider{{ $i }}_description" id="section1_slider{{ $i }}_description">{{ $homePageSettings?->{"section1_slider{$i}_description"} }}</textarea>
                                        @error("section1_slider{$i}_description")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @endfor

                        </div>
                    </section>
                    <hr>
                    <section id="section-2">
                        <div class="container">
                            <h3 class="mb-4">Section 2</h3>
                            <div class="row g-4">
                                <div class="col-md-6 mt-2">
                                    <label for="section2_exchange_rate" class="form-label">Exchange Rate</label>
                                    <input type="number"
                                        class="form-control @error('section2_exchange_rate') is-invalid @enderror"
                                        name="section2_exchange_rate" id="section2_exchange_rate"
                                        value="{{ $homePageSettings->section2_exchange_rate ?? '' }}">
                                    @error('section2_exchange_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="section2_transition_fees" class="form-label">Transition Fees</label>
                                    <input type="number"
                                        class="form-control @error('section2_transition_fees') is-invalid @enderror"
                                        name="section2_transition_fees" id="section2_transition_fees"
                                        value="{{ $homePageSettings->section2_transition_fees ?? '' }}">
                                    @error('section2_transition_fees')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-3">
                        <div class="container">
                            <h3 class="mb-4">Section 3</h3>
                            <div class="row g-4">
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="col-md-6 mt-2">
                                        <label for="section3_card_icon{{ $i }}" class="form-label">Card
                                            {{ $i }} Icon</label>
                                        <input type="file"
                                            class="form-control @error('section3_card_icon{{ $i }}') is-invalid @enderror"
                                            name="section3_card_icon{{ $i }}"
                                            id="section3_card_icon{{ $i }}" accept="image/*">
                                        @error('section3_card_icon' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <img src="{{ getMediaUrl($homePage, 'section3_card_icon' . $i, 'img/feature/feature-icon-' . $i . '.png') }}"
                                            class="img-fluid" alt="Card {{ $i }} Icon" width="50px">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section3_card_title{{ $i }}" class="form-label">Card
                                            {{ $i }} Title</label>
                                        <input type="text"
                                            class="form-control @error('section3_card_title{{ $i }}') is-invalid @enderror"
                                            name="section3_card_title{{ $i }}"
                                            id="section3_card_title{{ $i }}"
                                            value="{{ $homePageSettings->{"section3_card_title$i"} ?? '' }}">
                                        @error('section3_card_title' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section3_card_description{{ $i }}" class="form-label">Card
                                            {{ $i }} Description</label>
                                        <textarea class="form-control @error('section3_card_description{{ $i }}') is-invalid @enderror"
                                            name="section3_card_description{{ $i }}" id="section3_card_description{{ $i }}"
                                            rows="3">{{ $homePageSettings->{"section3_card_description$i"} ?? '' }}</textarea>
                                        @error('section3_card_description' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-4">
                        <div class="container">
                            <h3 class="mb-4">Section 4</h3>
                            <div class="row g-4">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section4_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section4_image') is-invalid @enderror"
                                        type="file" name="section4_image" id="section4_image" accept="image/*">
                                    @error('section4_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($homePage, 'section4_image', 'img/why-choose-us/wh-img-1.png') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section4_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section4_pre_title') is-invalid @enderror"
                                        name="section4_pre_title" id="section4_pre_title"
                                        value="{{ $homePageSettings->section4_pre_title ?? '' }}">
                                    @error('section4_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section4_title" class="form-label">Main Title</label>
                                    <input type="text"
                                        class="form-control @error('section4_title') is-invalid @enderror"
                                        name="section4_title" id="section4_title"
                                        value="{{ $homePageSettings->section4_title ?? '' }}">
                                    @error('section4_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section4_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section4_description') is-invalid @enderror" name="section4_description"
                                        id="section4_description" rows="4">{{ $homePageSettings->section4_description ?? '' }}</textarea>
                                    @error('section4_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lines -->
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="col-md-6 mt-2">
                                        <label for="section4_feature_icon{{ $i }}" class="form-label">Feature
                                            {{ $i }} Icon</label>
                                        <input type="file"
                                            class="form-control @error('section4_feature_icon{{ $i }}') is-invalid @enderror"
                                            name="section4_feature_icon{{ $i }}"
                                            id="section4_feature_icon{{ $i }}" accept="image/*">
                                        @error('section4_feature_icon' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <img src="{{ getMediaUrl($homePage, 'section4_feature_icon' . $i, 'img/feature/feature-icon-' . $i . '.png') }}"
                                            class="img-fluid" alt="Feature {{ $i }} Icon" width="50px">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section4_feature_title{{ $i }}" class="form-label">Feature
                                            {{ $i }} Title</label>
                                        <input type="text"
                                            class="form-control @error('section4_feature_title{{ $i }}') is-invalid @enderror"
                                            name="section4_feature_title{{ $i }}"
                                            id="section4_feature_title{{ $i }}"
                                            value="{{ $homePageSettings->{"section4_feature_title$i"} ?? '' }}">
                                        @error('section4_feature_title' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section4_feature_description{{ $i }}"
                                            class="form-label">Feature {{ $i }} Description</label>
                                        <textarea class="form-control @error('section4_feature_description{{ $i }}') is-invalid @enderror"
                                            name="section4_feature_description{{ $i }}" id="section4_feature_description{{ $i }}"
                                            rows="3">{{ $homePageSettings->{"section4_feature_description$i"} ?? '' }}</textarea>
                                        @error('section4_feature_description' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-5">
                        <div class="container">
                            <h3 class="mb-4">Section 5</h3>
                            <div class="row g-4">
                                <div class="col-md-6 mt-2">
                                    <label for="section5_happy_customers" class="form-label">Happy Customers</label>
                                    <input type="number"
                                        class="form-control @error('section5_happy_customers') is-invalid @enderror"
                                        name="section5_happy_customers" id="section5_happy_customers"
                                        value="{{ $homePageSettings->section5_happy_customers ?? '' }}">
                                    @error('section5_happy_customers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="section5_years_banking" class="form-label">Years in Banking</label>
                                    <input type="number"
                                        class="form-control @error('section5_years_banking') is-invalid @enderror"
                                        name="section5_years_banking" id="section5_years_banking"
                                        value="{{ $homePageSettings->section5_years_banking ?? '' }}">
                                    @error('section5_years_banking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="section5_our_branches" class="form-label">Our Branches</label>
                                    <input type="number"
                                        class="form-control @error('section5_our_branches') is-invalid @enderror"
                                        name="section5_our_branches" id="section5_our_branches"
                                        value="{{ $homePageSettings->section5_our_branches ?? '' }}">
                                    @error('section5_our_branches')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="section5_projects" class="form-label">Successful Projects</label>
                                    <input type="number"
                                        class="form-control @error('section5_projects') is-invalid @enderror"
                                        name="section5_projects" id="section5_projects"
                                        value="{{ $homePageSettings->section5_projects ?? '' }}">
                                    @error('section5_projects')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-6">
                        <div class="container">
                            <h3 class="mb-4">Section 6</h3>
                            <div class="row g-4">
                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section6_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section6_pre_title') is-invalid @enderror"
                                        name="section6_pre_title" id="section6_pre_title"
                                        value="{{ $homePageSettings->section6_pre_title ?? '' }}">
                                    @error('section6_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section6_title" class="form-label">Main Title</label>
                                    <input type="text"
                                        class="form-control @error('section6_title') is-invalid @enderror"
                                        name="section6_title" id="section6_title"
                                        value="{{ $homePageSettings->section6_title ?? '' }}">
                                    @error('section6_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- 4 cards having icon, title and description --}}
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="col-md-6 mt-2">
                                        <label for="section6_card_icon{{ $i }}" class="form-label">Card
                                            {{ $i }} Icon</label>
                                        <input type="file"
                                            class="form-control @error('section6_card_icon{{ $i }}') is-invalid @enderror"
                                            name="section6_card_icon{{ $i }}"
                                            id="section6_card_icon{{ $i }}" accept="image/*">
                                        @error('section6_card_icon' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <img src="{{ getMediaUrl($homePage, 'section6_card_icon' . $i, 'img/service/service-icon-' . $i . '.png') }}"
                                            class="img-fluid" alt="Card {{ $i }} Icon" width="50px">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section6_card_title{{ $i }}" class="form-label">Card
                                            {{ $i }} Title</label>
                                        <input type="text"
                                            class="form-control @error('section6_card_title{{ $i }}') is-invalid @enderror"
                                            name="section6_card_title{{ $i }}"
                                            id="section6_card_title{{ $i }}"
                                            value="{{ $homePageSettings->{"section6_card_title$i"} ?? '' }}">
                                        @error('section6_card_title' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section6_card_description{{ $i }}"
                                            class="form-label">Card {{ $i }} Description</label>
                                        <textarea class="form-control @error('section6_card_description{{ $i }}') is-invalid @enderror"
                                            name="section6_card_description{{ $i }}" id="section6_card_description{{ $i }}"
                                            rows="3">{{ $homePageSettings->{"section6_card_description$i"} ?? '' }}</textarea>
                                        @error('section6_card_description' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-7">
                        <div class="container">
                            <h3 class="mb-4">Section 7</h3>
                            <div class="row g-4">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section7_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section7_image') is-invalid @enderror"
                                        type="file" name="section7_image" id="section7_image" accept="image/*">
                                    @error('section7_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($homePage, 'section7_image', 'img/shopping/shopping-1.png') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section7_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section7_pre_title') is-invalid @enderror"
                                        name="section7_pre_title" id="section7_pre_title"
                                        value="{{ $homePageSettings->section7_pre_title ?? '' }}">
                                    @error('section7_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section7_title" class="form-label">Main Title</label>
                                    <input type="text"
                                        class="form-control @error('section7_title') is-invalid @enderror"
                                        name="section7_title" id="section7_title"
                                        value="{{ $homePageSettings->section7_title ?? '' }}">
                                    @error('section7_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section7_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section7_description') is-invalid @enderror" name="section7_description"
                                        id="section7_description" rows="4">{{ $homePageSettings->section7_description ?? '' }}</textarea>
                                    @error('section7_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Lines --}}
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="col-md-4 mt-2">
                                        <label for="section7_line{{ $i }}" class="form-label">Feature Line
                                            {{ $i }}</label>
                                        <input type="text"
                                            class="form-control @error('section7_line{{ $i }}') is-invalid @enderror"
                                            name="section7_line{{ $i }}"
                                            id="section7_line{{ $i }}"
                                            value="{{ $homePageSettings->{"section7_line$i"} ?? '' }}">
                                        @error('section7_line' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-8">
                        <div class="container">
                            <h3 class="mb-4">Section 8</h3>
                            <div class="row g-4">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section8_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section8_image') is-invalid @enderror"
                                        type="file" name="section8_image" id="section8_image" accept="image/*">
                                    @error('section8_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($homePage, 'section8_image', 'img/goal/goal-1.jpg') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section8_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section8_pre_title') is-invalid @enderror"
                                        name="section8_pre_title" id="section8_pre_title"
                                        value="{{ $homePageSettings->section8_pre_title ?? '' }}">
                                    @error('section8_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section8_title" class="form-label">Main Title</label>
                                    <input type="text"
                                        class="form-control @error('section8_title') is-invalid @enderror"
                                        name="section8_title" id="section8_title"
                                        value="{{ $homePageSettings->section8_title ?? '' }}">
                                    @error('section8_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section8_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section8_description') is-invalid @enderror" name="section8_description"
                                        id="section8_description" rows="4">{{ $homePageSettings->section8_description ?? '' }}</textarea>
                                    @error('section8_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lines -->
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="col-md-4 mt-2">
                                        <label for="section8_line{{ $i }}" class="form-label">Feature Line
                                            {{ $i }}</label>
                                        <input type="text"
                                            class="form-control @error('section8_line{{ $i }}') is-invalid @enderror"
                                            name="section8_line{{ $i }}"
                                            id="section8_line{{ $i }}"
                                            value="{{ $homePageSettings->{"section8_line$i"} ?? '' }}">
                                        @error('section8_line' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>




                    <div class="text-right mt-5">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
