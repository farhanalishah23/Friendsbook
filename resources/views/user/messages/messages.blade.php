@foreach ($messages as $message)
    @if ($message->sender_id === auth()->id())
        <!-- Sent Message -->
        <div class="flex gap-2 flex-row-reverse items-end">
            <img src="{{ getUserProfileImage(auth()->user(), 'profile_image') }}" alt="" class="w-5 h-5 rounded-full shadow">
            <div class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                {{ $message->message }}

                {{-- ✅ Show attachment if exists --}}
                @if ($message->getFirstMediaUrl('attachments'))
                    @php
                        $attachmentUrl = $message->getFirstMediaUrl('attachments');
                        $mimeType = $message->getFirstMedia('attachments')->mime_type ?? '';
                    @endphp

                    <div class="mt-2">
                        @if (Str::startsWith($mimeType, 'image/'))
                            <img src="{{ $attachmentUrl }}" class="h-24 rounded border">
                        @elseif (Str::startsWith($mimeType, 'video/'))
                            <video src="{{ $attachmentUrl }}" controls class="h-32 rounded border"></video>
                        @else
                            <a href="{{ $attachmentUrl }}" target="_blank" class="text-xs underline text-white">
                                📎 Download Attachment
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        
    @else
        <!-- Received Message -->
        <div class="flex gap-3">
            <img src="{{ getUserProfileImage($user, 'profile_image') }}" alt="" class="w-9 h-9 rounded-full shadow">
            <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery">
                {{ $message->message }}

                {{-- ✅ Attachment for received message --}}
                @if ($message->getFirstMediaUrl('attachments'))
                    @php
                        $attachmentUrl = $message->getFirstMediaUrl('attachments');
                        $mimeType = $message->getFirstMedia('attachments')->mime_type ?? '';
                    @endphp

                    <div class="mt-2">
                        @if (Str::startsWith($mimeType, 'image/'))
                            <img src="{{ $attachmentUrl }}" class="h-24 rounded border">
                        @elseif (Str::startsWith($mimeType, 'video/'))
                            <video src="{{ $attachmentUrl }}" controls class="h-32 rounded border"></video>
                        @else
                            <a href="{{ $attachmentUrl }}" target="_blank" class="text-xs underline text-blue-700 dark:text-white">
                                📎 Download Attachment
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Timestamp --}}
    <div class="flex justify-center">
        <div class="font-medium text-gray-500 text-sm dark:text-white/70">
            {{ $message->created_at->format('M d, Y h:i A') }}
        </div>
    </div>
@endforeach
