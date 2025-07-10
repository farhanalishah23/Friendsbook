<!-- Create Post -->
<div class="hidden lg:p-20 uk- open" id="create-post" uk-modal="">
    <div
        class="uk-modal-dialog tt relative overflow-hidden mx-auto bg-white shadow-xl rounded-lg md:w-[520px] w-full dark:bg-dark2">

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
                                <select id="ad-country" class=" w-full border px-3 py-2 rounded-lg text-sm">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-1/2">
                                <select id="ad-state" class=" w-full border px-3 py-2 rounded-lg text-sm"
                                    disabled>
                                    <option value="">Select State</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <select id="ad-cities" class=" w-full border px-3 py-2 rounded-lg text-sm" multiple
                                disabled>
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
</div>

<!-- jQuery Ajax Script -->
@push('scripts')
    <script>
        let tipsEnabled = 0;

        $('#enable-tips-toggle').on('change', function() {
            tipsEnabled = this.checked ? 1 : 0;
        });


        // Media Preview
        function resetPreview() {
            $('#post-preview').remove(); // remove if already present
        }
        let selectedFiles = {
            images: [],
            videos: []
        };

        function createPreview(file, type) {
            let index = Date.now() + Math.random(); // unique identifier
            let previewHTML =
                `<div class="relative preview-item" data-type="${type}" data-index="${index}">
            ${type === 'image'
                ? `<img src="${URL.createObjectURL(file)}" class="rounded-lg max-h-60 object-contain" style="width: 100px;object-fit: cover;height: 100px;" />`
                : `<video controls class="w-full rounded-lg max-h-60 object-contain" style="width: 100px;object-fit: cover;height: 100px;"><source src="${URL.createObjectURL(file)}" type="${file.type}"></video>`
            }
            <button type="button" class="absolute top-1 right-1 text-white bg-black bg-opacity-50 rounded-full p-1 text-xs remove-preview" title="Remove">&times;</button>
        </div>`;

            $('.previews-data').append(previewHTML);

            // Push into selectedFiles only here
            selectedFiles[type + 's'].push({
                file,
                index
            });
        }



        function resetCreateStatusForm() {
            $('#post-content').val('');
            $('#post-image').val('');
            $('#post-video').val('');
            $('.previews-data').empty(); // removes all preview media
            selectedFiles = {
                images: [],
                videos: []
            }; // reset selection

            // Reset Tips Toggle
            tipsEnabled = 0;
            $('#enable-tips-toggle').prop('checked', false);
        }



        $(document).ready(function() {
            $(document).on('click', '.remove-preview', function() {
                const $preview = $(this).closest('.preview-item');
                const index = $preview.data('index');
                const type = $preview.data('type');

                selectedFiles[type + 's'] = selectedFiles[type + 's'].filter(f => f.index !== index);
                $preview.remove();
            });


            // Clear when modal hides
            UIkit.util.on('#create-post', 'hidden', function() {
                resetCreateStatusForm();
            })

            $('#upload-image').on('click', function() {
                $('#post-video').val(''); // Clear video if image is being selected
                $('#post-image').click();
            });

            $('#upload-video').on('click', function() {
                $('#post-image').val(''); // Clear image if video is being selected
                $('#post-video').click();
            });

            $('#post-image').on('change', function() {
                const files = Array.from(this.files);
                for (const file of files) {
                    if (!file.type.startsWith('image/')) continue;
                    createPreview(file, 'image');
                }
                this.value = ''; // reset input
            });

            $('#post-video').on('change', function() {
                const files = Array.from(this.files);
                for (const file of files) {
                    if (!file.type.startsWith('video/')) continue;
                    createPreview(file, 'video');
                }
                this.value = ''; // reset input
            });



            $('#create-post-btn').on('click', function() {
                let formData = new FormData();
                let content = $('#post-content').val().trim();
                let selectedCities = $('#ad-cities').val(); // array of selected city IDs

                if (selectedFiles.images.length > 0 && selectedFiles.videos.length > 0) {
                    showToast('Please upload either images or videos, not both.');
                    return;
                }

                if (!content && selectedFiles.images.length === 0 && selectedFiles.videos.length === 0) {
                    showToast('Please write something or upload media.');
                    return;
                }


                formData.append('content', content);
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('is_ad', isAd);
                if (isAd) {
                    formData.append('target_url', $('#ad-target-url').val());
                    formData.append('button_text', $('#ad-button-text').val());
                }

                selectedFiles.images.forEach(fileObj => {
                    formData.append('images[]', fileObj.file);
                });

                selectedFiles.videos.forEach(fileObj => {
                    formData.append('videos[]', fileObj.file);
                });

                formData.append('enable_tips', tipsEnabled);
                if ($('#ad-country').val()) formData.append('country', $('#ad-country').val());
                if ($('#ad-state').val()) formData.append('state', $('#ad-state').val());
                if (selectedCities.length > 0) {
                    selectedCities.forEach(cityId => {
                        formData.append('cities[]', cityId);
                    });
                }


                $.ajax({
                    url: '{{ route('posts.store') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    xhr: function() {
                        let xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                let percent = Math.round((evt.loaded / evt.total) *
                                    100);
                                $('#upload-progress').val(percent);
                            }
                        }, false);
                        return xhr;
                    },
                    beforeSend: function() {
                        $('#upload-progress').val(0);
                        $('.progress-bar-wrapper').removeClass('hidden');
                        $('#create-post-btn').text('Posting...').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#feed-container').prepend(res.post_html);
                            UIkit.modal('#create-post').hide();
                            resetCreateStatusForm();
                            showToast('Post created successfully.', 'success');
                        } else {
                            showToast(res.message || 'Something went wrong!');
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || 'Validation failed!';
                        showToast(msg);
                    },
                    complete: function() {
                        $('#create-post-btn').text('Post').prop('disabled', false);
                        $('.progress-bar-wrapper').addClass('hidden');
                    }
                });
            });
        });
    </script>
@endpush
