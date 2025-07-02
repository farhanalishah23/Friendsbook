@extends('admin.layouts.master')

@section('title', 'Manage About Us')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center my-2">About Us</h1>
        @include('admin.common.alerts')

        <form action="{{ route('admin.updateAboutUs') }}" method="POST" enctype="multipart/form-data">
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
                            <div class="row g-4">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section1_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section1_image') is-invalid @enderror"
                                        type="file" name="section1_image" id="section1_image" accept="image/*">
                                    @error('section1_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($aboutUs, 'section1_image', 'img/about/about-img-1.png') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section1_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section1_pre_title') is-invalid @enderror"
                                        name="section1_pre_title" id="section1_pre_title"
                                        value="{{ $aboutUsSettings->section1_pre_title ?? '' }}">
                                    @error('section1_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section1_title" class="form-label">Main Title</label>
                                    <input type="text" class="form-control @error('section1_title') is-invalid @enderror"
                                        name="section1_title" id="section1_title"
                                        value="{{ $aboutUsSettings->section1_title ?? '' }}">
                                    @error('section1_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section1_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section1_description') is-invalid @enderror" name="section1_description"
                                        id="section1_description" rows="4">{{ $aboutUsSettings->section1_description ?? '' }}</textarea>
                                    @error('section1_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lines -->
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="col-md-4 mt-2">
                                        <label for="section1_line{{ $i }}" class="form-label">Feature Line
                                            {{ $i }}</label>
                                        <input type="text"
                                            class="form-control @error('section1_line{{ $i }}') is-invalid @enderror"
                                            name="section1_line{{ $i }}" id="section1_line{{ $i }}"
                                            value="{{ $aboutUsSettings->{"section1_line$i"} ?? '' }}">
                                        @error('section1_line' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor

                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-2">
                        <div class="container">
                            <h3 class="mb-4">Section 2</h3>
                            <div class="row g-4">
                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section2_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section2_pre_title') is-invalid @enderror"
                                        name="section2_pre_title" id="section2_pre_title"
                                        value="{{ $aboutUsSettings->section2_pre_title ?? '' }}">
                                    @error('section2_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section2_title" class="form-label">Main Title</label>
                                    <input type="text"
                                        class="form-control @error('section2_title') is-invalid @enderror"
                                        name="section2_title" id="section2_title"
                                        value="{{ $aboutUsSettings->section2_title ?? '' }}">
                                    @error('section2_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- 4 cards having icon, title and description --}}
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="col-md-6 mt-2">
                                        <label for="section2_card_icon{{ $i }}" class="form-label">Card
                                            {{ $i }} Icon</label>
                                        <input type="file"
                                            class="form-control @error('section2_card_icon{{ $i }}') is-invalid @enderror"
                                            name="section2_card_icon{{ $i }}"
                                            id="section2_card_icon{{ $i }}" accept="image/*">
                                        @error('section2_card_icon' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <img src="{{ getMediaUrl($aboutUs, 'section2_card_icon' . $i, 'img/service/service-icon-' . $i . '.png') }}"
                                            class="img-fluid" alt="Card {{ $i }} Icon" width="50px">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section2_card_title{{ $i }}" class="form-label">Card
                                            {{ $i }} Title</label>
                                        <input type="text"
                                            class="form-control @error('section2_card_title{{ $i }}') is-invalid @enderror"
                                            name="section2_card_title{{ $i }}"
                                            id="section2_card_title{{ $i }}"
                                            value="{{ $aboutUsSettings->{"section2_card_title$i"} ?? '' }}">
                                        @error('section2_card_title' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section2_card_description{{ $i }}"
                                            class="form-label">Card {{ $i }} Description</label>
                                        <textarea class="form-control @error('section2_card_description{{ $i }}') is-invalid @enderror"
                                            name="section2_card_description{{ $i }}" id="section2_card_description{{ $i }}"
                                            rows="3">{{ $aboutUsSettings->{"section2_card_description$i"} ?? '' }}</textarea>
                                        @error('section2_card_description' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                    <hr>
                    <section id="section-3">
                        <div class="container">
                            <h3 class="mb-4">Section 3</h3>
                            <div class="row g-4">
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section3_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section3_image') is-invalid @enderror"
                                        type="file" name="section3_image" id="section3_image" accept="image/*">
                                    @error('section3_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($aboutUs, 'section3_image', 'img/shopping/shopping-1.png') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section3_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section3_pre_title') is-invalid @enderror"
                                        name="section3_pre_title" id="section3_pre_title"
                                        value="{{ $aboutUsSettings->section3_pre_title ?? '' }}">
                                    @error('section3_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section3_title" class="form-label">Main Title</label>
                                    <input type="text" class="form-control @error('section3_title') is-invalid @enderror"
                                        name="section3_title" id="section3_title"
                                        value="{{ $aboutUsSettings->section3_title ?? '' }}">
                                    @error('section3_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section3_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section3_description') is-invalid @enderror" name="section3_description"
                                        id="section3_description" rows="4">{{ $aboutUsSettings->section3_description ?? '' }}</textarea>
                                    @error('section3_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Lines --}}
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="col-md-4 mt-2">
                                        <label for="section3_line{{ $i }}" class="form-label">Feature Line
                                            {{ $i }}</label>
                                        <input type="text"
                                            class="form-control @error('section3_line{{ $i }}') is-invalid @enderror"
                                            name="section3_line{{ $i }}" id="section3_line{{ $i }}"
                                            value="{{ $aboutUsSettings->{"section3_line$i"} ?? '' }}">
                                        @error('section3_line' . $i)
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
                                    <img src="{{ getMediaUrl($aboutUs, 'section4_image', 'img/goal/goal-1.jpg') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section4_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section4_pre_title') is-invalid @enderror"
                                        name="section4_pre_title" id="section4_pre_title"
                                        value="{{ $aboutUsSettings->section4_pre_title ?? '' }}">
                                    @error('section4_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section4_title" class="form-label">Main Title</label>
                                    <input type="text" class="form-control @error('section4_title') is-invalid @enderror"
                                        name="section4_title" id="section4_title"
                                        value="{{ $aboutUsSettings->section4_title ?? '' }}">
                                    @error('section4_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section4_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section4_description') is-invalid @enderror" name="section4_description"
                                        id="section4_description" rows="4">{{ $aboutUsSettings->section4_description ?? '' }}</textarea>
                                    @error('section4_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lines -->
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="col-md-4 mt-2">
                                        <label for="section4_line{{ $i }}" class="form-label">Feature Line
                                            {{ $i }}</label>
                                        <input type="text"
                                            class="form-control @error('section4_line{{ $i }}') is-invalid @enderror"
                                            name="section4_line{{ $i }}" id="section4_line{{ $i }}"
                                            value="{{ $aboutUsSettings->{"section4_line$i"} ?? '' }}">
                                        @error('section4_line' . $i)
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
                                <!-- Image Upload -->
                                <div class="col-md-6">
                                    <label for="section5_image" class="form-label">Upload Image</label>
                                    <input class="form-control @error('section5_image') is-invalid @enderror"
                                        type="file" name="section5_image" id="section5_image" accept="image/*">
                                    @error('section5_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Image display -->
                                <div class="col-md-6">
                                    <img src="{{ getMediaUrl($aboutUs, 'section5_image', 'img/shopping/shopping-1.png') }}"
                                        alt="Image" class="img-fluid" width="200">
                                </div>

                                <!-- Pre Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section5_pre_title" class="form-label">Pre Title</label>
                                    <input type="text"
                                        class="form-control @error('section5_pre_title') is-invalid @enderror"
                                        name="section5_pre_title" id="section5_pre_title"
                                        value="{{ $aboutUsSettings->section5_pre_title ?? '' }}">
                                    @error('section5_pre_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Title -->
                                <div class="col-md-6 mt-2">
                                    <label for="section5_title" class="form-label">Main Title</label>
                                    <input type="text" class="form-control @error('section5_title') is-invalid @enderror"
                                        name="section5_title" id="section5_title"
                                        value="{{ $aboutUsSettings->section5_title ?? '' }}">
                                    @error('section5_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mt-2">
                                    <label for="section5_description" class="form-label">Description</label>
                                    <textarea class="form-control @error('section5_description') is-invalid @enderror" name="section5_description"
                                        id="section5_description" rows="4">{{ $aboutUsSettings->section5_description ?? '' }}</textarea>
                                    @error('section5_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lines -->
                                @for ($i = 1; $i <= 2; $i++)
                                    <div class="col-md-6 mt-2">
                                        <label for="section5_feature_icon{{ $i }}" class="form-label">Feature
                                            {{ $i }} Icon</label>
                                        <input type="file"
                                            class="form-control @error('section5_feature_icon{{ $i }}') is-invalid @enderror"
                                            name="section5_feature_icon{{ $i }}"
                                            id="section5_feature_icon{{ $i }}" accept="image/*">
                                        @error('section5_feature_icon' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <img src="{{ getMediaUrl($aboutUs, 'section5_feature_icon' . $i, 'img/service/service-icon-' . $i . '.png') }}"
                                            class="img-fluid" alt="Feature {{ $i }} Icon" width="50px">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section5_feature_title{{ $i }}" class="form-label">Feature
                                            {{ $i }} Title</label>
                                        <input type="text"
                                            class="form-control @error('section5_feature_title{{ $i }}') is-invalid @enderror"
                                            name="section5_feature_title{{ $i }}"
                                            id="section5_feature_title{{ $i }}"
                                            value="{{ $aboutUsSettings->{"section5_feature_title$i"} ?? '' }}">
                                        @error('section5_feature_title' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="section5_feature_description{{ $i }}"
                                            class="form-label">Feature {{ $i }} Description</label>
                                        <textarea class="form-control @error('section5_feature_description{{ $i }}') is-invalid @enderror"
                                            name="section5_feature_description{{ $i }}" id="section5_feature_description{{ $i }}"
                                            rows="3">{{ $aboutUsSettings->{"section5_feature_description$i"} ?? '' }}</textarea>
                                        @error('section5_feature_description' . $i)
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
