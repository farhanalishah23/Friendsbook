<div class="flex gap-2 items-start">
    <img src="{{ getUserProfileImage($comment->user, 'profile_image') }}" class="w-6 h-6 rounded-full">
    <div>
        <div class="font-medium text-black dark:text-white">{{ $comment->user->name }}</div>
        <div>{{ $comment->body }}</div>
    </div>
</div>
