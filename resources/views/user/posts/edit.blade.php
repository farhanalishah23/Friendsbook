@extends('layouts.master')

@section('title', 'Edit Post')

@section('content')
    <main id="site__main" class="2xl:ml-[--w-side] xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
        <div class="mx-auto max-w-[680px]">
            <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
                <h2 class="text-sm font-medium text-black"> Edit Post </h2>
            </div>



            <div class="space-y-5 mt-3 p-2">
                <textarea
                    class="w-full !text-black placeholder:!text-black !bg-white !border-transparent focus:!border-transparent focus:!ring-transparent !font-normal !text-xl dark:!text-white dark:placeholder:!text-white dark:!bg-slate-800"
                    name="content" id="post-content" rows="6" placeholder="What do you have in mind?">{{ old('content', $post->content) }}</textarea>
            </div>

            {{-- Spatie Media Preview with Delete --}}
            <div class="previews-data flex gap-3 flex-wrap px-3">
                @foreach (['images', 'videos'] as $collection)
                    @foreach ($post->getMedia($collection) as $media)
                        <div class="relative w-24 h-24 group">
                            @if (Str::startsWith($media->mime_type, 'image'))
                                <img src="{{ $media->getFullUrl() }}" class="w-full h-full object-cover rounded" />
                            @elseif(Str::startsWith($media->mime_type, 'video'))
                                <video class="w-full h-full object-cover rounded" controls>
                                    <source src="{{ $media->getFullUrl() }}">
                                </video>
                            @endif

                            {{-- Delete Button (always visible) --}}
                            <button type="button"
                                class="delete-media-btn absolute top-1 right-1 flex bg-red-600 text-white rounded-full w-5 h-5 text-xs items-center justify-center z-10"
                                data-media-id="{{ $media->id }}"
                                data-delete-url="{{ route('media.destroy', [$media->id]) }}">
                                &times;
                            </button>
                        </div>
                    @endforeach
                @endforeach
            </div>




            <div class="progress-bar-wrapper hidden px-3">
                <progress id="upload-progress" value="0" max="100" class="w-full h-1"></progress>
            </div>

            <input type="file" name="images[]" id="post-image" accept="image/*" multiple hidden>
            <input type="file" name="videos[]" id="post-video" accept="video/*" multiple hidden>

            <div class="flex items-center gap-2 text-sm py-2 px-4 font-medium flex-wrap">
                <button type="button" id="upload-image"
                    class="flex items-center gap-1.5 bg-sky-50 text-sky-600 rounded-full py-1 px-2 border-2 border-sky-100 dark:bg-sky-950 dark:border-sky-900">
                    <ion-icon name="image" class="text-base"></ion-icon> Image
                </button>
                <button type="button" id="upload-video"
                    class="flex items-center gap-1.5 bg-teal-50 text-teal-600 rounded-full py-1 px-2 border-2 border-teal-100 dark:bg-teal-950 dark:border-teal-900">
                    <ion-icon name="videocam" class="text-base"></ion-icon> Video
                </button>
            </div>

            {{-- Tips & Ad Toggles --}}
            <div class="px-5">
                <div class="border-t border-b border-gray-200">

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
                            <input type="checkbox" id="enable-tips-toggle" name="enable_tips"
                                {{ $post->enable_tips ? 'checked' : '' }}>
                            <span class="switch-button !relative"></span>
                        </label>
                    </div>

                    {{-- Toggle for Ads --}}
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
                            <input type="checkbox" id="create-ad-toggle" name="is_ad" {{ $post->is_ad ? 'checked' : '' }}>
                            <span class="switch-button !relative"></span>
                        </label>

                        {{-- Ad Fields --}}
                        <div class="ad-fields px-4 my-3 {{ $post->is_ad ? '' : 'hidden' }}">
                            <div class="flex gap-4">
                                <input type="url" name="target_url" id="ad-target-url" placeholder="Target URL"
                                    value="{{ old('target_url', $post->target_url) }}"
                                    class="w-1/2 border px-3 py-2 rounded-lg text-sm">
                                <input type="text" name="button_text" id="ad-button-text"
                                    placeholder="Button Text (e.g. Learn More)"
                                    value="{{ old('button_text', $post->button_text) }}"
                                    class="w-1/2 border px-3 py-2 rounded-lg text-sm">
                            </div>
                        </div>

                        <div class="ad-location-fields px-4 mb-3 {{ $post->is_ad ? '' : 'hidden' }}">
                            <div class="flex gap-4 mb-3">
                                <div class="w-1/2">
                                    <select id="ad-country" name="country"
                                        class="select2 border px-3 py-2 rounded-lg text-sm" style="width: 100%;"
                                        data-states-url="{{ config('services.countriesnow.states_url') }}">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country['name'] }}"
                                                {{ $post->country == $country['name'] ? 'selected' : '' }}>
                                                {{ $country['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-1/2">
                                    <select id="ad-state" name="state"
                                        class="select2 border px-3 py-2 rounded-lg text-sm" style="width: 100%;"
                                        data-cities-url="{{ config('services.countriesnow.cities_url') }}">
                                        <option value="{{ $post->state }}">{{ $post->state ?? 'Select State' }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <select id="ad-cities" name="cities[]"
                                    class="select2 border px-3 py-2 rounded-lg text-sm" style="width: 100%;" multiple>
                                    @foreach ($post->cities ?? [] as $city)
                                        <option value="{{ $city }}" selected>{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <button type="button" id="update-post-btn" data-post-id="{{ $post->uuid }}"
                    data-update-url="{{ route('posts.update', $post->uuid) }}"
                    class="button bg-blue-500 text-white py-2 px-12 text-[14px] mt-3 text-end">
                    Update
                </button>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/posts.js') }}"></script>
@endpush
