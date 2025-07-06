@props(['post'])

<div id="edit-post-modal-{{ $post->uuid }}" class="hidden lg:p-20" uk-modal>
    <div
        class="uk-modal-dialog tt relative overflow-hidden mx-auto bg-white shadow-xl rounded-lg md:w-[520px] w-full dark:bg-dark2">

        <!-- Header -->
        <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
            <h2 class="text-sm font-medium text-black dark:text-white">Edit Post</h2>

            <!-- Close button -->
            <button type="button" class="button-icon absolute top-0 right-0 m-2.5 uk-modal-close">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Textarea -->
        <div class="space-y-5 mt-3 p-4">
            <textarea id="edit-post-content-{{ $post->uuid }}"
                class="w-full !text-black placeholder:!text-black !bg-white !border-transparent focus:!border-transparent focus:!ring-transparent !font-normal !text-xl dark:!text-white dark:placeholder:!text-white dark:!bg-slate-800"
                rows="6" placeholder="Edit your post...">{{ $post->content }}</textarea>
        </div>

        <!-- Footer -->
        <div class="p-5 flex justify-end items-center gap-2">
            <button type="button"
                class="bg-gray-100 text-gray-600 dark:bg-slate-700 dark:text-white py-2 px-6 text-sm rounded-full uk-modal-close">
                Cancel
            </button>
            <button type="button"
                class="update-post-btn button bg-blue-500 text-white py-2 px-6 text-sm rounded-full"
                data-post-id="{{ $post->uuid }}">
                Update
            </button>
        </div>
    </div>
</div>
