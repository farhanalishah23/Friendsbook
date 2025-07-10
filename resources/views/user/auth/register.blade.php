@extends('layouts.auth')
@section('title', 'Register')

@section('content')

    <div class="sm:flex">

        <div
            class="relative lg:w-[580px] md:w-96 w-full p-10 min-h-screen bg-white shadow-xl flex items-center pt-10 dark:bg-slate-900 z-10">

            <div class="w-full lg:max-w-sm mx-auto space-y-10"
                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">

                <!-- logo image -->
                <a href="#">
                    <img src="{{ asset('assets/images/logo.png') }}" class="w-28 absolute top-10 left-10 dark:hidden"
                        alt="">
                </a>
                <a href="#">
                    <img src="{{ asset('assets/images/logo-light.png') }}"
                        class="w-28 absolute top-10 left-10 hidden dark:!block" alt="">
                </a>

                <!-- optional logo icon -->
                <div class="hidden">
                    <img class="w-12" src="{{ asset('assets/images/logo-icon.png') }}" alt="Vibetrendx logo">
                </div>

                <!-- title -->
                <div>
                    <h2 class="text-2xl font-semibold mb-1.5"> Sign up to get started </h2>
                    <p class="text-sm text-gray-700 font-normal">
                        If you already have an account,
                        <a href="{{ route('get.login') }}" class="text-blue-700">Login here!</a>
                    </p>
                </div>

                <!-- session alerts -->
                @include('common.alerts')

                <!-- form -->
                <form method="POST" action="{{ route('register.submit') }}"
                    class="space-y-7 text-sm text-black font-medium dark:text-white"
                    uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                    @csrf

                    <div class="grid grid-cols-2 gap-4 gap-y-7">

                        <!-- First name -->
                        <div>
                            <label for="name">First name</label>
                            <div class="mt-2.5">
                                <input id="name" name="name" type="text" placeholder="First name" required
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Last name -->
                        <div>
                            <label for="last_name">Last name</label>
                            <div class="mt-2.5">
                                <input id="last_name" name="last_name" type="text" placeholder="Last name"
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5"
                                    value="{{ old('last_name') }}">
                                @error('last_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-span-2">
                            <label for="email">Email address</label>
                            <div class="mt-2.5">
                                <input id="email" name="email" type="email" placeholder="Email" required
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="col-span-2">
                            <label for="phone">Phone</label>
                            <div class="mt-2.5">
                                <input id="phone" name="phone" type="text" placeholder="Phone number" required
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Country -->
                        <div class="col-span-2">
                            <label for="country">Country</label>
                            <select id="country" name="country" class="select2 w-full" required>
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- State -->
                        <div class="col-span-2">
                            <label for="state">State</label>
                            <select id="state" name="state" class="select2 w-full" required>
                                <option value="">Select State</option>
                            </select>
                        </div>

                        <!-- Cities (Multi-Select) -->
                        <div class="col-span-2">
                            <label for="cities">Cities</label>
                            <select id="cities" name="cities[]" multiple="multiple" class="select2 w-full" required>
                                <!-- Options added dynamically -->
                            </select>
                        </div>




                        <!-- Password -->
                        <div>
                            <label for="password">Password</label>
                            <div class="mt-2.5">
                                <input id="password" name="password" type="password" placeholder="***" required
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5">
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="mt-2.5">
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    placeholder="***" required
                                    class="!w-full !rounded-lg !bg-transparent !shadow-sm !border-slate-200 dark:!border-slate-800 dark:!bg-white/5">
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="col-span-2">
                            <label class="inline-flex items-center" id="rememberme">
                                <input type="checkbox" id="accept-terms" name="terms"
                                    class="!rounded-md accent-red-800" {{ old('terms') ? 'checked' : '' }} />
                                <span class="ml-2">
                                    You agree to our
                                    <a href="#" class="text-blue-700 hover:underline">terms of use</a>
                                </span>
                            </label>
                            @error('terms')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="col-span-2">
                            <button type="submit" class="button bg-primary text-white w-full">Get Started</button>
                        </div>
                    </div>

                    <div class="text-center flex items-center gap-6 mt-6">
                        <hr class="flex-1 border-slate-200 dark:border-slate-800">
                        Or continue with
                        <hr class="flex-1 border-slate-200 dark:border-slate-800">
                    </div>

                    <!-- Social Login -->
                    <div class="flex gap-2 mt-4"
                        uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 400; repeat: true">

                        <a href="{{ route('auth.google') }}"
                            class="button flex-1 flex items-center gap-2 bg-red-600 text-white text-sm">
                            <ion-icon name="logo-google" class="text-lg"></ion-icon> Google
                        </a>


                    </div>

                </form>
            </div>
        </div>

        <!-- Image Slider -->
        <div class="flex-1 relative bg-primary max-md:hidden">
            <div class="relative w-full h-full" tabindex="-1" uk-slideshow="animation: slide; autoplay: true">

                <ul class="uk-slideshow-items w-full h-full">
                    <li class="w-full">
                        <img src="{{ asset('assets/images/post/img-3.jpg') }}" alt=""
                            class="w-full h-full object-cover uk-animation-kenburns uk-animation-reverse uk-transform-origin-center-left">
                        <div class="absolute bottom-0 w-full uk-transition-slide-bottom-small z-10">
                            <div class="max-w-xl w-full mx-auto pb-32 px-5 z-30 relative"
                                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                                <img class="w-12" src="{{ asset('assets/images/logo-icon.png') }}" alt="logo">
                                <h4 class="!text-white text-2xl font-semibold mt-7" uk-slideshow-parallax="y: 600,0,0">
                                    Connect With Friends </h4>
                                <p class="!text-white text-lg mt-7 leading-8" uk-slideshow-parallax="y: 800,0,0;">
                                    Keep your friends updated with what’s happening in your life.
                                </p>
                            </div>
                        </div>
                        <div class="w-full h-96 bg-gradient-to-t from-black absolute bottom-0 left-0"></div>
                    </li>
                    <li class="w-full">
                        <img src="{{ asset('assets/images/post/img-2.jpg') }}" alt=""
                            class="w-full h-full object-cover uk-animation-kenburns uk-animation-reverse uk-transform-origin-center-left">
                        <div class="absolute bottom-0 w-full uk-transition-slide-bottom-small z-10">
                            <div class="max-w-xl w-full mx-auto pb-32 px-5 z-30 relative"
                                uk-scrollspy="target: > *; cls: uk-animation-scale-up; delay: 100 ;repeat: true">
                                <img class="w-12" src="{{ asset('assets/images/logo-icon.png') }}" alt="logo">
                                <h4 class="!text-white text-2xl font-semibold mt-7" uk-slideshow-parallax="y: 800,0,0">
                                    Connect With Friends </h4>
                                <p class="!text-white text-lg mt-7 leading-8" uk-slideshow-parallax="y: 800,0,0;">
                                    Stay connected with the people who matter most.
                                </p>
                            </div>
                        </div>
                        <div class="w-full h-96 bg-gradient-to-t from-black absolute bottom-0 left-0"></div>
                    </li>
                </ul>

                <div class="flex justify-center">
                    <ul class="inline-flex flex-wrap justify-center absolute bottom-8 gap-1.5 uk-dotnav uk-slideshow-nav">
                    </ul>
                </div>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });

            $('#country').on('change', function() {
                const country = $(this).val();
                $('#state').html('<option>Loading...</option>').trigger('change');
                $('#cities').html('').trigger('change');

                fetch("{{ config('services.countriesnow.states_url') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            country: country
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        let stateOptions = '<option value="">Select State</option>';
                        data.data.states.forEach(state => {
                            stateOptions +=
                                `<option value="${state.name}">${state.name}</option>`;
                        });
                        $('#state').html(stateOptions).trigger('change');
                    });
            });

            $('#state').on('change', function() {
                const country = $('#country').val();
                const state = $(this).val();

                $('#cities').html('<option>Loading...</option>').trigger('change');

                fetch("{{ config('services.countriesnow.cities_url') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            country: country,
                            state: state
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        let cityOptions = '';
                        data.data.forEach(city => {
                            cityOptions += `<option value="${city}">${city}</option>`;
                        });
                        $('#cities').html(cityOptions).trigger('change');
                    });
            });
        });
    </script>
@endpush
