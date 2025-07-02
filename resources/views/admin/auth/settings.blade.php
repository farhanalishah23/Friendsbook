@extends('admin.layouts.master')

@section('title', 'Settings')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center my-2">Settings</h1>
        @include('admin.common.alerts')

        {{-- Nav Tabs --}}
        <ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{ request()->get('tab') == 'password' || !request()->has('tab') ? 'active' : '' }}"
                    id="password-tab" data-bs-toggle="tab"href="{{ route('admin.settings', ['tab' => 'password']) }}"
                    role="tab" data-bs-target="#password" aria-controls="password" aria-selected="true">Password</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->get('tab') == 'logo' ? 'active' : '' }}" id="logo-tab"
                    data-bs-toggle="tab" href="{{ route('admin.settings', ['tab' => 'logo']) }}" role="tab"
                    data-bs-target="#logo" aria-controls="logo" aria-selected="false">Website Logo</a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->get('tab') == 'banner' ? 'active' : '' }}" id="banner-tab"
                    data-bs-toggle="tab" href="{{ route('admin.settings', ['tab' => 'banner']) }}" role="tab"
                    data-bs-target="#banner" aria-controls="banner" aria-selected="false">Banners</a>
            </li> --}}
        </ul>

        {{-- Tab Panes --}}
        <div class="tab-content" id="settingsTabContent">

            {{-- Password Tab --}}
            <div class="tab-pane fade {{ request()->get('tab') == 'password' || !request()->has('tab') ? 'show active' : '' }}"
                id="password" role="tabpanel">
                <form action="{{ route('admin.changePassword') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card shadow-sm my-4">
                        <div class="card-header d-flex justify-content-between">
                            <h4>Password</h4>
                            {{-- Submit Button --}}
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                        <div class="card-body">
                            {{-- Password Fields --}}
                            <div class="row">
                                {{-- Current Password --}}
                                <div class="col-md-12 form-group">
                                    <label>Current Password</label>
                                    <input type="password" name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- New Password --}}
                                <div class="col-md-6 form-group">
                                    <label>New Password</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Confirm New Password --}}
                                <div class="col-md-6 form-group">
                                    <label>Confirm New Password</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Logo Tab --}}
            <div class="tab-pane fade {{ request()->get('tab') == 'logo' ? 'show active' : '' }}" id="logo"
                role="tabpanel">
                <form action="{{ route('admin.updateSiteLogo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card shadow-sm my-4">
                        <div class="card-header d-flex justify-content-between">
                            <h4>Website Logo</h4>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                        <div class="card-body">
                            {{-- Change Password Form --}}


                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="site_logo">Upload Site Logo</label>
                                    <input type="file" name="site_logo" id="site_logo"
                                        class="form-control @error('site_logo') is-invalid @enderror" accept="image/*">
                                    <span>Default Size: <code>250px × 100px</code></span>
                                    @error('site_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($siteLogo)
                                        <div class="mt-2">
                                            <img src="{{ $siteLogo->getFirstMediaUrl('site_logo') }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            {{-- Banners Tab --}}
            {{-- <div class="tab-pane fade {{ request()->get('tab') == 'banner' ? 'show active' : '' }}" id="banner"
                role="tabpanel">
                <form action="{{ route('admin.updateLandingBanner') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card shadow-sm my-4">
                        <div class="card-header d-flex justify-content-between">
                            <h4>Landing Page Banner</h4>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="banner_image">Banner Image</label>
                                    <input type="file" name="banner_image" id="banner_image"
                                        class="form-control @error('banner_image') is-invalid @enderror" accept="image/*">

                                    @error('banner_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($landingBannerImage)
                                        <div class="mt-2">
                                            <img src="{{ $landingBannerImage }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <h4>Banner Details (English)</h4>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="banner_heading_en">Banner Heading</label>
                                    <input type="text" name="banner_heading_en" id="banner_heading_en"
                                        class="form-control @error('banner_heading_en') is-invalid @enderror"
                                        value="{{ old('banner_heading_en', siteSetting('banner_heading_en')) }}">

                                    @error('banner_heading_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="banner_description_en">Banner Description</label>
                                    <textarea name="banner_description_en" id="banner_description_en" rows="3"
                                        class="form-control @error('banner_description_en') is-invalid @enderror">{{ old('banner_description_en', siteSetting('banner_description_en')) }}</textarea>

                                    @error('banner_description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </form>

                <form action="{{ route('admin.updateBanner') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card shadow-sm my-4">
                        <div class="card-header d-flex justify-content-between">
                            <h4>Banner Images</h4>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="ad_details_banner">Ad Details</label>
                                    <input type="file" name="ad_details_banner" id="ad_details_banner"
                                        class="form-control @error('ad_details_banner') is-invalid @enderror"
                                        accept="image/*">

                                    @error('ad_details_banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($adDetailsBanner)
                                        <div class="mt-2">
                                            <img src="{{ $adDetailsBanner }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="faq_banner">FAQ's</label>
                                    <input type="file" name="faq_banner" id="faq_banner"
                                        class="form-control @error('faq_banner') is-invalid @enderror" accept="image/*">

                                    @error('faq_banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($faqBanner)
                                        <div class="mt-2">
                                            <img src="{{ $faqBanner }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="about_us_banner">About Us</label>
                                    <input type="file" name="about_us_banner" id="about_us_banner"
                                        class="form-control @error('about_us_banner') is-invalid @enderror"
                                        accept="image/*">

                                    @error('about_us_banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($aboutUsBanner)
                                        <div class="mt-2">
                                            <img src="{{ $aboutUsBanner }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="contact_us_banner">Contact Us</label>
                                    <input type="file" name="contact_us_banner" id="contact_us_banner"
                                        class="form-control @error('contact_us_banner') is-invalid @enderror"
                                        accept="image/*">

                                    @error('contact_us_banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($contactUsBanner)
                                        <div class="mt-2">
                                            <img src="{{ $contactUsBanner }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="terms_and_condition_banner">Terms & Conidition</label>
                                    <input type="file" name="terms_and_condition_banner"
                                        id="terms_and_condition_banner"
                                        class="form-control @error('terms_and_condition_banner') is-invalid @enderror"
                                        accept="image/*">

                                    @error('terms_and_condition_banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    @if ($termsAndConditionBanner)
                                        <div class="mt-2">
                                            <img src="{{ $termsAndConditionBanner }}" alt="Current Banner"
                                                style="max-width: 25%; height: auto;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div> --}}

        </div>
    </div>
@endsection
