<div id="post-{{ $post->uuid }}" class="bg-white rounded-xl shadow-sm text-sm font-medium border1 dark:bg-dark2 mb-5">
    <!-- Post header -->
    <div class="flex gap-3 sm:p-4 p-2.5 text-sm font-medium">
        <a href="#"><img src="{{ getUserProfileImage($post->user, 'profile_image') }}"
                class="w-9 h-9 rounded-full"></a>
        <div class="flex-1">
            <a href="#">
                <h4 class="text-black dark:text-white">{{ $post->user->name }}</h4>
            </a>

            <div class="text-xs flex items-center flex-wrap gap-1 mt-0.5">
                <span class="text-gray-500 dark:text-white/80">{{ $post->created_at->diffForHumans() }}</span>

                @if ($post->is_ad)
                    · <span class="text-sky-500 font-semibold">Sponsored</span>

                    @if (auth()->id() === $post->user_id)
                        · <span
                            class="px-2 py-0.5 text-xs rounded-full font-semibold
                        {{ $post->status ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $post->status ? 'Active' : 'Inactive' }}
                        </span>
                    @endif
                @endif
            </div>
        </div>

        @if (auth()->id() === $post->user_id)
            <div class="-mr-1">
                <button type="button" class="button-icon w-8 h-8"
                    uk-toggle="target: #post-options-{{ $post->uuid }}">
                    <ion-icon class="text-xl" name="ellipsis-horizontal"></ion-icon>
                </button>
                <div id="post-options-{{ $post->uuid }}"
                    uk-dropdown="pos: bottom-right; animation: uk-animation-scale-up; mode: click">
                    <nav>
                        {{-- <a href="#" class="edit-post" uk-toggle="target: #edit-post-modal-{{ $post->uuid }}"
                            data-post-id="{{ $post->uuid }}" data-content="{{ e($post->content) }}">
                            <ion-icon name="create-outline" class="text-xl shrink-0"></ion-icon> Edit
                        </a> --}}
                        <a href="{{ route('posts.edit', $post->uuid) }}" class="edit-post"
                            data-post-id="{{ $post->uuid }}" data-content="{{ e($post->content) }}">
                            <ion-icon name="create-outline" class="text-xl shrink-0"></ion-icon> Edit
                        </a>

                        <a href="#" class="delete-post text-red-500" data-post-id="{{ $post->uuid }}">
                            <ion-icon name="trash-outline" class="text-xl shrink-0"></ion-icon> Delete
                        </a>

                        @if ($post->is_ad && auth()->id() === $post->user_id)
                            <a href="#"
                                class="toggle-ad-status flex items-center gap-2 text-sm px-3 py-2 border-t border-gray-100 dark:border-slate-700"
                                data-post-id="{{ $post->uuid }}" data-current-status="{{ $post->status }}">
                                <ion-icon name="toggle" class="text-lg"></ion-icon>
                                <span class="text-gray-600 dark:text-white">
                                    {{ $post->status ? 'Deactivate Ad' : 'Activate Ad' }}
                                </span>
                            </a>
                        @endif

                    </nav>
                </div>
            </div>
            <!-- Edit Post Modal -->
            <x-edit-post-modal :post="$post" />
        @endif
    </div>

    <!-- Post content -->
    <div class="sm:px-4 p-2.5 pt-0">
        <p class="font-normal post-content-{{ $post->uuid }}">{{ $post->content }}</p>
    </div>

    @php
        $imageMedia = $post->getMedia('images');
        $videoMedia = $post->getMedia('videos');
        $allMedia = $imageMedia->concat($videoMedia);
    @endphp

    @if ($allMedia->count())
        <!-- Unified Media Slider -->
        <div class="relative uk-visible-toggle sm:px-4" tabindex="-1" uk-slideshow="animation: push; ratio: 4:3">
            <ul class="uk-slideshow-items overflow-hidden rounded-xl" uk-lightbox>
                @foreach ($allMedia as $media)
                    <li class="w-full">
                        @if (Str::startsWith($media->mime_type, 'image/'))
                            <a class="inline" href="{{ $media->getUrl() }}">
                                <img src="{{ $media->getUrl() }}" class="w-full h-full absolute object-cover">
                            </a>
                        @elseif (Str::startsWith($media->mime_type, 'video/'))
                            <video controls class="sm:rounded-lg w-full h-full object-cover">
                                <source src="{{ $media->getUrl() }}" type="{{ $media->mime_type }}">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if ($allMedia->count() > 1)
                <a class="nav-prev left-6" href="#" uk-slideshow-item="previous">
                    <ion-icon name="chevron-back" class="text-2xl"></ion-icon>
                </a>
                <a class="nav-next right-6" href="#" uk-slideshow-item="next">
                    <ion-icon name="chevron-forward" class="text-2xl"></ion-icon>
                </a>
            @endif
        </div>
    @endif

    @if ($post->is_ad && $post->ad)
        <div class="px-4 py-2 text-right">
            <a href="{{ $post->ad->target_url }}" target="_blank"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-md transition">
                {{ $post->ad->button_text ?? 'Learn More' }}
            </a>
        </div>
    @endif


    <!-- Post icons -->
    <div class="sm:p-4 p-2.5 flex items-center justify-between gap-4 text-xs font-semibold">
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2.5">
                <button type="button"
                    class="button-icon like-button {{ $post->is_liked_by_auth ? 'text-blue-500 bg-blue-100' : 'text-gray-500 bg-gray-100' }}"
                    data-post-id="{{ $post->uuid }}">
                    <ion-icon class="text-lg like-icon"
                        name="{{ $post->is_liked_by_auth ? 'thumbs-up' : 'thumbs-up-outline' }}">
                    </ion-icon>
                </button>
                <span class="like-count-{{ $post->uuid }}">{{ $post->likes_count }}</span>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" class="button-icon bg-slate-200/70 dark:bg-slate-700 comment-toggle"
                    data-post-id="{{ $post->uuid }}">
                    <ion-icon class="text-lg" name="chatbubble-ellipses"></ion-icon>
                </button>
                <span>{{ $post->comments_count }}</span>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Tip Icon (if tips are enabled) -->
            @if ($post->enable_tips && $post->user->id !== auth()->id())
                <button type="button" class="button-icon" uk-toggle="target: #tip-modal-{{ $post->uuid }}"
                    title="Tip this post">
                    <ion-icon class="text-xl text-amber-500" name="cash-outline"></ion-icon>
                </button>

                <!-- Tip Modal -->
                <x-tip-modal :post="$post" />
            @endif

            <!-- Share Button -->
            <button type="button" class="button-icon ml-auto share-button" data-post-id="{{ $post->uuid }}"
                data-post-url="{{ route('posts.show', $post->uuid) }}">
                <ion-icon class="text-xl" name="share-outline"></ion-icon>
            </button>
        </div>

    </div>

    <!-- Comments section -->
    <div class="comments-container-{{ $post->uuid }} px-4 pb-4 mb-2">
        <div class="space-y-3 text-sm">
            @foreach ($post->comments->take(1) as $comment)
                <div class="flex gap-2 items-start">
                    <img src="{{ getUserProfileImage($comment->user, 'profile_image') }}"
                        class="w-6 h-6 rounded-full">
                    <div>
                        <div class="font-medium text-black dark:text-white">{{ $comment->user->name }}</div>
                        <div>{{ $comment->body }}</div>
                    </div>
                </div>
            @endforeach

            @if ($post->comments->count() > 1)
                <x-all-comments-modal :post="$post" />
            @endif
        </div>

        <!-- Add comment form -->
        <form class="mt-3 flex items-center gap-2 add-comment-form" data-post-id="{{ $post->uuid }}">
            <img src="{{ getUserProfileImage(auth()->user(), 'profile_image') }}" class="w-6 h-6 rounded-full">
            <input type="text" class="w-full border rounded-full px-3 py-1.5 text-sm" name="comment"
                placeholder="Add a comment...">
            <button type="submit" class="text-sm bg-secondery rounded-full px-3 py-1.5">Post</button>
        </form>
    </div>

</div>
