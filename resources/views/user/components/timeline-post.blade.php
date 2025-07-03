<div id="post-{{ $post->id }}" class="bg-white rounded-xl shadow-sm text-sm font-medium border1 dark:bg-dark2 mb-5">
    <!-- Post header -->
    <div class="flex gap-3 sm:p-4 p-2.5 text-sm font-medium">
        <a href="#"><img src="{{ getUserProfileImage($post->user, 'profile_image') }}"
                class="w-9 h-9 rounded-full"></a>
        <div class="flex-1">
            <a href="#">
                <h4 class="text-black dark:text-white">{{ $post->user->name }}</h4>
            </a>
            <div class="text-xs text-gray-500 dark:text-white/80">{{ $post->created_at->diffForHumans() }}</div>
        </div>
        @if (auth()->id() === $post->user_id)
            <div class="-mr-1">
                <button type="button" class="button-icon w-8 h-8"
                    uk-toggle="target: #post-options-{{ $post->id }}">
                    <ion-icon class="text-xl" name="ellipsis-horizontal"></ion-icon>
                </button>

                <div id="post-options-{{ $post->id }}"
                    uk-dropdown="pos: bottom-right; animation: uk-animation-scale-up; mode: click">
                    <nav>

                        <a href="#" class="edit-post" data-post-id="{{ $post->id }}"
                            data-content="{{ e($post->content) }}">
                            <ion-icon name="create-outline" class="text-xl shrink-0"></ion-icon> Edit
                        </a>

                        <a href="#" class="delete-post text-red-500" data-post-id="{{ $post->id }}">
                            <ion-icon name="trash-outline" class="text-xl shrink-0"></ion-icon> Delete
                        </a>
                    </nav>
                </div>
            </div>
        @endif

    </div>


    <div class="sm:px-4 p-2.5 pt-0">
        <p class="font-normal post-content-{{ $post->id }}">{{ $post?->content }}</p>
    </div>

    @if ($post->hasMedia('images') && $post->getMedia('images')->count() > 1)
        <!-- Image Slider -->
        <div class="relative uk-visible-toggle sm:px-4" tabindex="-1" uk-slideshow="animation: push;ratio: 4:3">
            <ul class="uk-slideshow-items overflow-hidden rounded-xl" uk-lightbox>
                @foreach ($post->getMedia('images') as $image)
                    <li class="w-full">
                        <a class="inline" href="{{ $image->getUrl() }}">
                            <img src="{{ $image->getUrl() }}" class="w-full h-full absolute object-cover">
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="nav-prev left-6" href="#" uk-slideshow-item="previous"> <ion-icon name="chevron-back"
                    class="text-2xl"></ion-icon> </a>
            <a class="nav-next right-6" href="#" uk-slideshow-item="next"> <ion-icon name="chevron-forward"
                    class="text-2xl"></ion-icon></a>
        </div>
    @elseif ($post->hasMedia('images'))
        <!-- Single Image -->
        <div class="relative w-full lg:h-96 h-full sm:px-4">
            <img src="{{ $post->getFirstMediaUrl('images') }}" class="sm:rounded-lg w-full h-full object-cover">
        </div>
    @elseif ($post->hasMedia('videos'))
        <!-- Video -->
        <div class="relative w-full lg:h-96 h-full sm:px-4">
            <video controls class="sm:rounded-lg w-full h-full object-cover">
                <source src="{{ $post->getFirstMediaUrl('videos') }}" type="video/mp4">
            </video>
        </div>
    @endif



    <!-- Like, Comment, Share Section -->
    <div class="sm:p-4 p-2.5 flex items-center gap-4 text-xs font-semibold">
        <div class="flex items-center gap-2.5">
            <button type="button" class="button-icon text-red-500 bg-red-100 like-button"
                data-post-id="{{ $post->id }}">
                <ion-icon class="text-lg" name="heart"></ion-icon>
            </button>
            <span class="like-count-{{ $post->id }}">{{ $post->likes_count }}</span>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" class="button-icon bg-slate-200/70 dark:bg-slate-700 comment-toggle"
                data-post-id="{{ $post->id }}">
                <ion-icon class="text-lg" name="chatbubble-ellipses"></ion-icon>
            </button>
            <span>{{ $post->comments_count }}</span>
        </div>

        <button type="button" class="button-icon ml-auto">
            <ion-icon class="text-xl" name="share-outline"></ion-icon>
        </button>
    </div>

    <!-- Comments Section -->
    <div class="comments-container-{{ $post->id }} hidden px-4 pb-4">
        <div class="space-y-3 text-sm">
            @foreach ($post->comments->take(3) as $comment)
                <div class="flex gap-2 items-start">
                    <img src="{{ getUserProfileImage($comment->user, 'profile_image') }}" class="w-6 h-6 rounded-full">
                    <div>
                        <div class="font-medium text-black dark:text-white">{{ $comment->user->name }}</div>
                        <div>{{ $comment->body }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Add Comment -->
        <form class="mt-3 flex items-center gap-2 add-comment-form" data-post-id="{{ $post->id }}">
            <img src="{{ getUserProfileImage(auth()->user(), 'profile_image') }}" class="w-6 h-6 rounded-full">
            <input type="text" class="w-full border rounded-full px-3 py-1.5 text-sm" name="comment"
                placeholder="Add a comment...">
            <button type="submit" class="text-sm bg-secondery rounded-full px-3 py-1.5">Post</button>
        </form>
    </div>
</div>
