@extends('layouts.master')

@section('title', 'Calling...')

@section('content')
<main id="site__main" class="h-screen w-screen relative overflow-hidden">

    {{-- Background image --}}
    <div class="absolute inset-0">
        {{-- <img src="{{ $user->profile_picture_url ?? 'https://images.ctfassets.net/16nm6vz43ids/6wiOV6XmGn9zstxBjyXl0M/968f924d03ebea33c420be95046de61f/Hidden_laptop_features_you_should_use_now.jpg?fm=webp&q=65' }}"
             alt="User Image"
             class="w-full h-full object-cover brightness-50"> --}}
    </div>

<div class="relative z-10 flex items-center justify-center h-full">
    <div class="bg-gray-900/80 backdrop-blur-lg rounded-2xl p-6 w-[300px] flex flex-col items-center space-y-5 shadow-lg">

        {{-- User image --}}
        <img src="{{ $user->profile_picture_url ?? 'https://i.pravatar.cc/150?img=1' }}"
             class="w-24 h-24 object-cover rounded-full border-4 border-white shadow-lg" alt="User">

        {{-- Call info --}}
        <div class="text-center text-white">
            <h2 class="text-lg font-semibold">{{ $user->name ?? 'Unknown User' }}</h2>
            <p class="text-sm text-black-200">Connecting...</p>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-center space-x-4 pt-2">
            {{-- Mute --}}
            <button id="mute-btn"
                    class="w-12 h-12 bg-gray-700 hover:bg-yellow-600 rounded-full flex items-center justify-center transition">
                <ion-icon name="mic-off-outline" class="text-xl text-black-400"></ion-icon>
            </button>

            {{-- End Call --}}
            <button id="end-call-btn"
                    class="w-14 h-14 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition">
                <ion-icon name="call-outline" class="text-2xl text-white rotate-135"></ion-icon>
            </button>

            {{-- Speaker --}}
            <button id="speaker-btn"
                    class="w-12 h-12 bg-gray-700 hover:bg-green-600 rounded-full flex items-center justify-center transition">
                <ion-icon name="volume-high-outline" class="text-xl text-black-400"></ion-icon>
            </button>
        </div>
    </div>
</div>

</main>
@endsection

@push('scripts')
<script type="module">
    import { createIcons, ionicons } from "https://unpkg.com/ionicons@7.1.0/dist/ionicons.esm.js";
    createIcons();
</script>

<script>
    $('#end-call-btn').on('click', function () {
        // End call logic (e.g., leave Agora channel)
        window.location.href = '/messages'; // or any route you want after call ends
    });

    $('#mute-btn').on('click', function () {
        // Mute logic here
        $(this).toggleClass('bg-gray-700 bg-yellow-600');
        let icon = $(this).find('ion-icon');
        icon.attr('name', icon.attr('name') === 'mic-off-outline' ? 'mic-outline' : 'mic-off-outline');
    });

    $('#speaker-btn').on('click', function () {
        // Speaker logic here
        // Optional depending on Agora API usage
    });
</script>
@endpush
