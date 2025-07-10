@extends('layouts.master')

@section('title', 'Create Post')

@section('content')
    <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">

        <!-- timeline -->

        <div class="mx-auto max-w-[680px]">
            <!-- Create Post -->
            <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
                <h2 class="text-sm font-medium text-black"> Create Post </h2>

                <!-- close button -->
                <button type="button" class="button-icon absolute top-0 right-0 m-2.5 uk-modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-5 mt-3 p-2">
                <textarea
                    class="w-full !text-black placeholder:!text-black !bg-white !border-transparent focus:!border-transparent focus:!ring-transparent !font-normal !text-xl dark:!text-white dark:placeholder:!text-white dark:!bg-slate-800"
                    name="content" id="post-content" rows="6" placeholder="What do you have in mind?"></textarea>
            </div>

            <div class="previews-data flex gap-3 flex-wrap px-3"></div>
            <div class="progress-bar-wrapper hidden px-3">
                <progress id="upload-progress" value="0" max="100" class="w-full h-1"></progress>
            </div>

            <input type="file" name="images[]" id="post-image" accept="image/*" multiple hidden>
            <input type="file" name="videos[]" id="post-video" accept="video/*" multiple hidden>

            <div class="flex items-center gap-2 text-sm py-2 px-4 font-medium flex-wrap">
                <button type="button" id="upload-image"
                    class="flex items-center gap-1.5 bg-sky-50 text-sky-600 rounded-full py-1 px-2 border-2 border-sky-100 dark:bg-sky-950 dark:border-sky-900">
                    <ion-icon name="image" class="text-base"></ion-icon>
                    Image
                </button>
                <button type="button" id="upload-video"
                    class="flex items-center gap-1.5 bg-teal-50 text-teal-600 rounded-full py-1 px-2 border-2 border-teal-100 dark:bg-teal-950 dark:border-teal-900">
                    <ion-icon name="videocam" class="text-base"></ion-icon>
                    Video
                </button>
            </div>

            <div class="px-5">
                <div class="border-t border-b border-gray-200">
                    {{-- Enable Tips --}}
                    <div class="w-full pt-2 mb-3">
                        <label class="switch flex justify-between items-center cursor-pointer gap-4">
                            <div class="flex items-start gap-3">
                                <div class="text-indigo-500 mt-0.5">
                                    <ion-icon name="cash-outline" class="text-2xl drop-shadow-md"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-sm text-gray-800">Enable Tips</h4>
                                    <p class="text-xs text-gray-500">Allow people to send you tips</p>
                                </div>
                            </div>
                            <input type="checkbox" id="enable-tips-toggle"><span class="switch-button !relative"></span>
                        </label>
                    </div>

                    {{-- Toggle to mark this as an ad --}}
                    <div class="w-full pt-2 mb-3">
                        <label class="switch flex justify-between items-center cursor-pointer gap-4">
                            <div class="flex items-start gap-3">
                                <div class="text-indigo-500 mt-0.5">
                                    <ion-icon name="megaphone" class="text-2xl drop-shadow-md"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-sm text-gray-800">Create Ad</h4>
                                    <p class="text-xs text-gray-500">Mark this post as an ad</p>
                                </div>
                            </div>
                            <input type="checkbox" id="create-ad-toggle"><span class="switch-button !relative"></span>
                        </label>

                        {{-- Show only if it's an ad --}}
                        <div class="ad-fields px-4 my-3 hidden">
                            <div class="flex gap-4">
                                <input type="url" id="ad-target-url" placeholder="Target URL"
                                    class="w-1/2 border px-3 py-2 rounded-lg text-sm">
                                <input type="text" id="ad-button-text" placeholder="Button Text (e.g. Learn More)"
                                    class="w-1/2 border px-3 py-2 rounded-lg text-sm">
                            </div>
                        </div>

                        {{-- Ad Location Filters --}}
                        <div class="ad-location-fields px-4 mb-3 hidden">
                            <div class="flex gap-4 mb-3">
                                <div class="w-1/2">
                                    <select id="ad-country" class="select2 border px-3 py-2 rounded-lg text-sm"
                                        style="width: 100%;"
                                        data-states-url="{{ config('services.countriesnow.states_url') }}">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-1/2">
                                    <select id="ad-state" class="select2 border px-3 py-2 rounded-lg text-sm"
                                        style="width: 100%;"
                                        data-cities-url="{{ config('services.countriesnow.cities_url') }}" disabled>
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <select id="ad-cities" class="select2 border px-3 py-2 rounded-lg text-sm"
                                    style="width: 100%;" multiple disabled>
                                    <option value="">Select Cities</option>
                                </select>
                            </div>
                        </div>


                    </div>
                </div>

                <div class="flex items-end gap-2 my-3" style="float: right;">
                    <button type="button" id="create-post-btn"
                        class="button bg-blue-500 text-white py-2 px-12 text-[14px]">
                        Post
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/posts.js') }}"></script>
@endpush
