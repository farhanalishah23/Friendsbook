@extends('layouts.master')

@section('title', 'Messages')

@section('content')
    <!-- main contents -->
 <main id="site__main" class="2xl:ml-[--w-side] xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
    <div class="relative overflow-hidden border -m-2.5 dark:border-slate-700">
        <div class="flex bg-white dark:bg-dark2">

            <!-- Sidebar -->
            <div class="md:w-[360px] relative border-r dark:border-slate-700">
                <div id="side-chat"
                     class="top-0 left-0 max-md:fixed max-md:w-5/6 max-md:h-screen bg-white z-50 max-md:shadow max-md:-translate-x-full dark:bg-dark2">

                    <!-- Heading title -->
                    <div class="p-4 border-b dark:border-slate-700">
                        <div class="flex mt-2 items-center justify-between">
                            <h2 class="text-2xl font-bold text-black ml-1 dark:text-white">Chats</h2>

                            <!-- Right action buttons -->
                            <div class="flex items-center gap-2.5">
                                <button class="group">
                                    <ion-icon name="settings-outline" class="text-2xl flex group-aria-expanded:rotate-180"></ion-icon>
                                </button>
                                <div class="md:w-[270px] w-full"
                                     uk-dropdown="pos: bottom-left; offset:10; animation: uk-animation-slide-bottom-small">
                                    <nav>
                                        <a href="#"><ion-icon class="text-2xl shrink-0 -ml-1" name="checkmark-outline"></ion-icon> Mark all as read</a>
                                        <a href="#"><ion-icon class="text-2xl shrink-0 -ml-1" name="notifications-outline"></ion-icon> Notifications setting</a>
                                        <a href="#"><ion-icon class="text-xl shrink-0 -ml-1" name="volume-mute-outline"></ion-icon> Mute notifications</a>
                                    </nav>
                                </div>

                                <button>
                                    <ion-icon name="checkmark-circle-outline" class="text-2xl flex"></ion-icon>
                                </button>

                                <!-- Mobile toggle menu -->
                                <button type="button" class="md:hidden"
                                        uk-toggle="target: #side-chat ; cls: max-md:-translate-x-full">
                                    <ion-icon name="chevron-down-outline"></ion-icon>
                                </button>
                            </div>
                        </div>

                        <!-- Search -->
                        <div class="relative mt-4">
                            <div class="absolute left-3 bottom-1/2 translate-y-1/2 flex">
                                <ion-icon name="search" class="text-xl"></ion-icon>
                            </div>
                            <input type="text" placeholder="Search" class="w-full !pl-10 !py-2 !rounded-lg">
                        </div>
                    </div>

                    <!-- Users list -->
                    <div class="space-y-2 p-2 overflow-y-auto md:h-[calc(100vh-204px)] h-[calc(100vh-130px)]">
                        @foreach ($users as $item)
                            <a href="#"
                               class="relative flex items-center gap-4 p-2 duration-200 rounded-xl hover:bg-secondery user-chat-trigger"
                               data-user-id="{{ $item->id }}">

                                <!-- User Avatar -->
                                <div class="relative w-14 h-14 shrink-0">
                                    <img src="{{ $item->avatar ?? 'assets/images/avatars/avatar-5.jpg' }}" alt=""
                                         class="object-cover w-full h-full rounded-full">
                                    <div class="w-4 h-4 absolute bottom-0 right-0 bg-green-500 rounded-full border border-white dark:border-slate-800"></div>
                                </div>

                                <!-- User Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <div class="mr-auto text-sm text-black dark:text-white font-medium">
                                            {{ $item->name ?? 'no name' }}
                                        </div>
                                        <div class="text-xs font-light text-gray-500 dark:text-white/70">09:40AM</div>
                                    </div>
                                    <div class="font-medium overflow-hidden text-ellipsis text-sm whitespace-nowrap">
                                        Love your photos 😍
                                    </div>
                                </div>

                            </a>
                        @endforeach
                    </div>

                </div> <!-- end #side-chat -->
            </div> <!-- end sidebar -->

            <!-- Chat area will go here -->
            <div class="flex-1" id="chat-box-container">
                <!-- This part will be dynamically loaded via AJAX -->
            </div>

        </div> <!-- end main flex -->
    </div> <!-- end relative -->
</main>

@endsection
@push('scripts')
<script>

        // Fetch latest messages only
    function fetchMessages(receiverId) {
        $.ajax({
            url: '/messages/' + receiverId,
            method: 'GET',
            success: function (response) {
                if ($('#chat-box-message').length) {
                    // alert(response)
                    $('#chat-box-message').html(response);
                    const box = $('#chat-box-message');
                    box.scrollTop(box.prop("scrollHeight")); // scroll to bottom
                }
            },
            error: function () {
                console.log('Failed to fetch messages');
            }
        });
    }

    // Start polling
    function startMessagePolling(receiverId) {
        clearInterval(pollingInterval);

        pollingInterval = setInterval(function () {
            fetchMessages(receiverId);
        }, 5000);
    }
    let pollingInterval = null;
    let currentReceiverId = null;

    $(document).ready(function () {

        // Chat user click
        $('.user-chat-trigger').on('click', function (e) {
            e.preventDefault();
            const userId = $(this).data('user-id');
            currentReceiverId = userId;

            $.ajax({
                url: '/chat/' + userId,
                type: 'GET',
                success: function (response) {
                    $('#chat-box-container').html(response);
                    startMessagePolling(userId); // start polling
                },
                error: function () {
                    alert('Failed to load chat.');
                }
            });
        });

        // Send message
        $(document).on('click', '#send-message-btn', function (e) {
            e.preventDefault();

            const receiverId = $(this).data('receiver-id');
            const content = $('#message-input').val();

            if (!content.trim()) {
                alert('Please enter a message.');
                return;
            }

            $.ajax({
                url: "{{ route('chat.send') }}",
                method: "POST",
                data: {
                    receiver_id: receiverId,
                    content: content,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    $('#message-input').val('');
                    fetchMessages(receiverId); // fetch latest messages after sending
                },
                error: function () {
                    alert('Failed to send message.');
                }
            });
        });
    });


</script>
@endpush

