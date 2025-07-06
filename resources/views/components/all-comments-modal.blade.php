@props(['post'])

@if ($post->comments->count() > 1)
    <!-- Trigger Button -->
    <button type="button"
        class="text-blue-500 text-sm mt-2 show-all-comments"
        data-post-id="{{ $post->uuid }}"
        data-url="{{ route('posts.comments', $post->uuid) }}"
        uk-toggle="target: #all-comments-modal-{{ $post->uuid }}">
        Show all comments
    </button>

    <!-- Modal -->
    <div id="all-comments-modal-{{ $post->uuid }}" class="uk-modal-container" uk-modal>
        <div class="uk-modal-dialog uk-modal-body bg-white dark:bg-dark2 rounded-xl max-w-2xl" style="width: 100%; padding: 20px;">
            <button class="uk-modal-close-default" type="button" uk-close style="float: right;"></button>
            <h3 class="text-lg font-semibold mb-4 text-black dark:text-white">All Comments</h3>
            <div id="all-comments-content-{{ $post->uuid }}" class="max-h-[60vh] overflow-y-auto space-y-4">
                <!-- Comments will be injected here via AJAX -->
            </div>
        </div>
    </div>
@endif
