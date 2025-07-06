@props(['comments', 'post'])

<div id="full-comments-list-{{ $post->uuid }}">
    @foreach ($comments as $comment)
        <div class="flex gap-2 items-start py-2 border-b border-gray-100 dark:border-slate-700">
            <img src="{{ getUserProfileImage($comment->user, 'profile_image') }}" class="w-6 h-6 rounded-full">
            <div>
                <div class="font-medium text-black dark:text-white">{{ $comment->user->name }}</div>
                <div>{{ $comment->body }}</div>
            </div>
        </div>
    @endforeach
</div>

@if ($comments->hasMorePages())
    <div class="text-center mt-4">
        <button type="button" class="load-more-comments text-sm text-blue-600 underline"
            data-url="{{ $comments->nextPageUrl() }}" data-post-id="{{ $post->uuid }}">
            Load more comments
        </button>
    </div>
@endif
