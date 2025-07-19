@foreach ($messages as $message)
    @if ($message->sender_id === auth()->id())
        <!-- Sent Message -->
        <div class="flex gap-2 flex-row-reverse items-end">
            <img src="{{ getUserProfileImage(auth()->user(), 'profile_image') }}" alt="" class="w-5 h-5 rounded-full shadow">
            <div class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                {{ $message->message }}
            </div>
        </div>
        
    @else
        <!-- Received Message -->
        <div class="flex gap-3">
            <img src="{{ getUserProfileImage($user, 'profile_image') }}" alt="" class="w-9 h-9 rounded-full shadow">
            <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery">
                {{ $message->message }}
            </div>
        </div>
    @endif

    <div class="flex justify-center">
        <div class="font-medium text-gray-500 text-sm dark:text-white/70">
            {{ $message->created_at->format('M d, Y h:i A') }}
        </div>
    </div>
@endforeach
