@extends('layouts.master')

@section('title', 'Messages')

@section('content')
    <main id="site__main" class="2xl:ml-[--w-side] xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
        <div class="relative overflow-hidden border -m-2.5 dark:border-slate-700">
            <div class="flex bg-white dark:bg-dark2">
                <!-- Sidebar -->
                <div class="md:w-[360px] relative border-r dark:border-slate-700">
                    <div id="side-chat"
                        class="top-0 left-0 max-md:fixed max-md:w-5/6 max-md:h-screen bg-white z-50 max-md:shadow max-md:-translate-x-full dark:bg-dark2">
                        <div class="p-4 border-b dark:border-slate-700">
                            <div class="flex mt-2 items-center justify-between">
                                <h2 class="text-2xl font-bold text-black ml-1 dark:text-white">Chats</h2>
                            </div>
                            <div class="relative mt-4">
                                <div class="absolute left-3 bottom-1/2 translate-y-1/2 flex">
                                    <ion-icon name="search" class="text-xl"></ion-icon>
                                </div>
                                <input type="text" placeholder="Search" class="w-full !pl-10 !py-2 !rounded-lg">
                            </div>
                        </div>
                        <div class="space-y-2 p-2 overflow-y-auto md:h-[calc(100vh-204px)] h-[calc(100vh-130px)]">
                            @foreach ($users as $item)
                                <a href="#"
                                    class="relative flex items-center gap-4 p-2 duration-200 rounded-xl hover:bg-secondery user-chat-trigger"
                                    data-user-id="{{ $item->id }}">
                                    <div class="relative w-14 h-14 shrink-0">
                                        <img src="{{ $item->getFirstMediaUrl('profile_image') ?: asset('assets/images/avatars/avatar-5.jpg') }}"
                                            class="object-cover w-full h-full rounded-full">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1.5">
                                            <div class="mr-auto text-sm text-black dark:text-white font-medium">
                                                {{ $item->name ?? 'no name' }}</div>

                                        </div>
                                        @php
                                            $allMessages = $item->sender->merge($item->receiver);
                                            $latestMessage = $allMessages->sortByDesc('created_at')->first();
                                        @endphp

                                        <div id="last-message-text-{{ $item->id }}"
                                            class="font-medium text-sm text-gray-700 truncate">
                                            {{ $latestMessage?->message ?? 'No messages yet' }}
                                        </div>
                                        {{-- <div class="font-medium overflow-hidden text-ellipsis text-sm whitespace-nowrap">
                                    Love your photos 😍
                                </div> --}}
                                        @php
                                            $unseenCount = \App\Models\Message::where('sender_id', $item->id)
                                                ->where('receiver_id', Auth::id())
                                                ->where('status', '0')
                                                ->count();
                                        @endphp

                                        @if ($unseenCount > 0)
                                            <div id="unread-count-{{ $item->id }}"
                                                class="absolute top-0 right-0 -m-1 bg-red-600 text-white text-xs px-1 rounded-full">
                                                {{ $unseenCount }}
                                            </div>
                                        @endif

                                    </div>

                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Chat Panel Loaded Here -->
                <div class="flex-1" id="chat-box-container">
                    <!-- Full chat panel will load via AJAX -->
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.3/echo.iife.js"></script>

    <script>
        let currentReceiverId = null;
        let currentUserId = {{ auth()->id() }};
        let currentChannel = null;

        $(document).ready(function() {

            // Echo Setup
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: 'rjoamrlufd12eetqs3j6',
                wsHost: '127.0.0.1',
                wsPort: 8080,
                forceTLS: false,
                encrypted: false,
                disableStats: true,
                enabledTransports: ['ws'],
            });

            // Load chat
            $('.user-chat-trigger').on('click', function(e) {
                e.preventDefault();
                const userId = $(this).data('user-id');
                currentReceiverId = userId;
                window.currentChatUserId = userId; // globally accessible

                markMessagesSeen(userId);

                $.ajax({
                    url: '/chat/' + userId,
                    type: 'GET',
                    success: function(response) {
                        $('#chat-box-container').html(response);
                        initChatEchoListener();
                    },
                    error: function() {
                        alert('Failed to load chat.');
                    }
                });
            });

            // Send message
            $(document).on('click', '#send-message-btn', function(e) {
                e.preventDefault();
                const receiverId = $(this).data('receiver-id');
                const content = $('#message-input').val().trim();
                const file = document.getElementById('attachment-input').files[0];

                if (!content && !file) {
                    alert('Please enter a message or attach a file.');
                    return;
                }

                const formData = new FormData();
                formData.append('receiver_id', receiverId);
                formData.append('content', content);
                formData.append('_token', '{{ csrf_token() }}');
                if (file) formData.append('attachment', file);

                $.ajax({
                    url: "{{ route('chat.send') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $('#message-input').val('');
                        $('#attachment-input').val('');
                        $('#attachment-preview-area').html('');
                    },
                    error: function() {
                        alert('Failed to send message.');
                    }
                });
            });

            // Typing indicator
            $(document).on('input', '#message-input', function() {
                if (!currentReceiverId) return;
                $.post("{{ route('chat.typing') }}", {
                    _token: "{{ csrf_token() }}",
                    receiver_id: currentReceiverId
                });
            });

            // File preview
            $(document).on('click', '#upload-attachment-btn', function() {
                $('#attachment-input').click();
            });

            $(document).on('change', '#attachment-input', function() {
                const file = this.files[0];
                const preview = $('#attachment-preview-area');
                preview.html('');
                if (!file) return;

                const fileType = file.type;
                const fileName = file.name;

                if (fileType.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.html(`
                        <div class="inline-block border rounded p-2 bg-white shadow">
                            <img src="${e.target.result}" class="h-24 rounded mb-1 object-cover">
                            <div class="text-xs text-gray-600 mt-1">📎 ${fileName}</div>
                        </div>`);
                    };
                    reader.readAsDataURL(file);
                } else if (fileType.startsWith('video/')) {
                    const videoURL = URL.createObjectURL(file);
                    preview.html(`
                    <div class="inline-block border rounded p-2 bg-white shadow">
                        <video controls class="h-32 rounded mb-1">
                            <source src="${videoURL}" type="${fileType}">
                        </video>
                        <div class="text-xs text-gray-600 mt-1">📎 ${fileName}</div>
                    </div>`);
                } else {
                    preview.html(`
                    <div class="inline-block border rounded p-2 bg-white shadow">
                        <div class="text-base text-gray-800">📎 ${fileName}</div>
                    </div>`);
                }
            });

            // Auto mark seen on scroll
            $('#chat-scroll-container').on('scroll', function() {
                const userId = window.currentChatUserId;
                if (userId) {
                    markMessagesSeen(userId);
                }
            });

            // Enter to send
            $(document).on('keydown', '#message-input', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    $('#send-message-btn').click();
                }
            });
        });

        function markMessagesSeen(userId) {
            $.ajax({
                url: '/chat/mark-seen/' + userId,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function() {
                    $(`#unread-count-${userId}`).remove();
                    console.log('✅ Messages marked as seen for user:', userId);
                },
                error: function() {
                    console.error('❌ Failed to mark messages as seen.');
                }
            });
        }

        function scrollChatToBottom() {
            const container = document.getElementById('chat-scroll-container');
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }

            const userId = window.currentChatUserId;
            if (userId) {
                markMessagesSeen(userId);
            }
        }

        function appendMessageToChatBox(data) {
            const isSender = data.sender_id === currentUserId;
            const alignment = isSender ? 'flex-row-reverse items-end' : 'gap-3';
            const bgClass = isSender ? 'bg-gradient-to-tr from-sky-500 to-blue-500 text-white' : 'bg-secondery text-black';
            const profileImage = isSender ?
                "{{ getUserProfileImage(auth()->user(), 'profile_image') }}" :
                $('#chat-box-message').data('user-avatar') || "{{ asset('assets/images/avatars/avatar-5.jpg') }}";

            let attachmentHtml = '';
            if (data.attachment_url) {
                const mime = data.attachment_mime || '';
                if (mime.startsWith('image/')) {
                    attachmentHtml = `<img src="${data.attachment_url}" class="h-24 mt-2 rounded border">`;
                } else if (mime.startsWith('video/')) {
                    attachmentHtml = `
                    <video controls class="h-32 mt-2 rounded border">
                        <source src="${data.attachment_url}" type="${mime}">
                    </video>`;
                } else {
                    attachmentHtml = `
                    <a href="${data.attachment_url}" target="_blank"
                       class="block text-xs mt-2 underline ${isSender ? 'text-white' : 'text-blue-700'}">
                        📎 Download Attachment
                    </a>`;
                }
            }

            const messageText = data.message ? data.message.replace(/\n/g, '<br>') : '';

            const html = `
            <div class="flex ${alignment} mb-2">
                <img src="${profileImage}" class="${isSender ? 'w-5 h-5' : 'w-9 h-9'} rounded-full shadow">
                <div class="px-4 py-2 rounded-[20px] max-w-sm ${bgClass}">
                    ${messageText}
                    ${attachmentHtml}
                </div>
            </div>
            <div class="text-center text-xs text-gray-500 mt-1 dark:text-white/70">
                ${new Date(data.created_at).toLocaleString()}
            </div>`;

            $('#chat-box-message').append(html);
            scrollChatToBottom();
        }

        function initChatEchoListener() {
            if (currentChannel) {
                currentChannel.stopListening('.ChatMessageSent');
            }

            console.log('📡 Listening on public-test channel');

            currentChannel = window.Echo.channel('public-test');

            currentChannel.listen('.ChatMessageSent', function(e) {
                const msg = e.message;
                const partnerId = currentUserId === parseInt(msg.sender_id) ? parseInt(msg.receiver_id) : parseInt(
                    msg.sender_id);

                const latestText = msg.message.length > 40 ? msg.message.slice(0, 40) + '...' : msg.message;
                $(`#last-message-text-${partnerId}`).text(latestText);

                if (currentReceiverId === partnerId) {
                    appendMessageToChatBox(msg);
                    $(`#unread-count-${partnerId}`).remove();
                    markMessagesSeen(partnerId);
                } else {
                    const unreadBadge = $(`#unread-count-${partnerId}`);
                    if (unreadBadge.length) {
                        let count = parseInt(unreadBadge.text()) || 0;
                        unreadBadge.text(count + 1);
                    } else {
                        const badgeHtml =
                            `<div id="unread-count-${partnerId}" class="absolute top-0 right-0 -m-1 bg-red-600 text-white text-xs px-1 rounded-full">1</div>`;
                        $(`a[data-user-id="${partnerId}"]`).append(badgeHtml);
                    }
                }
            });
            currentChannel
                .listen('.UserOnlineStatusChanged', (e) => {
                      console.log("UserOnlineStatusChanged event received:", e);
                    console.log("event executed");
                    const userId = e.userId;
                    const isOnline = e.status == 1;

                    console.log(`User ${userId} is now ${isOnline ? 'online' : 'offline'}`);

                    const indicator = $(`#online-indicator-${userId}`);
                    const text = $(`#online-text-${userId}`);

                    if (isOnline) {
                        indicator.removeClass('bg-gray-500').addClass('bg-teal-500');
                        text.removeClass('text-gray-400').addClass('text-green-500').text('Online');
                    } else {
                        indicator.removeClass('bg-teal-500').addClass('bg-gray-500');
                        text.removeClass('text-green-500').addClass('text-gray-400').text('Offline');
                    }
                });
            currentChannel.listen('.MessageSeenEvent', (e) => {
                const partnerId = e.receiverId;
                $(`#unread-count-${partnerId}`).remove();
            });

            currentChannel.listen('.UserTyping', (e) => {
                const senderId = e.sender_id;
                showTyping(senderId);
                setTimeout(() => hideTyping(senderId), 3000);
            });
        }

        function showTyping(userId) {
            $('#online-text-' + userId).hide();
            $('#typing-indicator-' + userId).show();
        }

        function hideTyping(userId) {
            $('#online-indicator-' + userId).show();
            $('#online-text-' + userId).show();
            $('#typing-indicator-' + userId).hide();
        }
    </script>

@endpush

{{-- @push('scripts')
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.3/echo.iife.js"></script>

    <script>
        let currentReceiverId = null;
        let currentUserId = {{ auth()->id() }};
        let currentChannel = null;

        $(document).ready(function() {
            // ✅ Echo Setup
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: 'rjoamrlufd12eetqs3j6',
                wsHost: '127.0.0.1',
                wsPort: 8080,
                wssPort: 8080,
                forceTLS: false,
                encrypted: false,
                disableStats: true,
                enabledTransports: ['ws'],
            });

            // ✅ Load chat on user click
            $('.user-chat-trigger').on('click', function(e) {
                e.preventDefault();
                var userId = $(this).data('user-id');
                currentReceiverId = userId;

                // ✅ Make userId globally available
                window.currentChatUserId = userId;

                $.ajax({
                    url: '/chat/mark-seen/' + userId,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // ya JS me dynamically set karo
                    },
                    success: function() {
                        // Unread count badge reset karo sidebar me
                        $(`#unread-count-${userId}`).remove();
                        console.log('Messages marked as seen for user:', userId);
                    },
                    error: function() {
                        console.error('Failed to mark messages as seen.');
                    }
                });

                $.ajax({
                    url: '/chat/' + userId,
                    type: 'GET',
                    success: function(response) {
                        $('#chat-box-container').html(response);
                        console.log('✅ AJAX chat loaded');
                        initChatEchoListener();

                    },
                    error: function() {
                        alert('Failed to load chat.');
                    }
                });
            });

            // ✅ Send Message
            $(document).on('click', '#send-message-btn', function(e) {
                e.preventDefault();

                const receiverId = $(this).data('receiver-id');
                const content = $('#message-input').val().trim();
                const file = document.getElementById('attachment-input').files[0];

                if (!content && !file) {
                    alert('Please enter a message or attach a file.');
                    return;
                }

                const formData = new FormData();
                formData.append('receiver_id', receiverId);
                formData.append('content', content);
                formData.append('_token', '{{ csrf_token() }}');
                if (file) formData.append('attachment', file);

                $.ajax({
                    url: "{{ route('chat.send') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $('#message-input').val('');
                        $('#attachment-input').val('');
                        $('#attachment-preview-area').html('');

                    },
                    error: function() {
                        alert('Failed to send message.');
                    }
                });
            });

            // ✅ Typing indicator
            $(document).on('input', '#message-input', function() {
                if (!currentReceiverId) return;
                $.post("{{ route('chat.typing') }}", {
                    _token: "{{ csrf_token() }}",
                    receiver_id: currentReceiverId
                });
            });

            // ✅ File Preview
            $(document).on('click', '#upload-attachment-btn', function() {
                $('#attachment-input').click();
            });

            $(document).on('change', '#attachment-input', function() {
                const file = this.files[0];
                const preview = $('#attachment-preview-area');
                preview.html('');
                if (!file) return;

                const fileType = file.type;
                const fileName = file.name;

                if (fileType.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.html(`
                        <div class="inline-block border rounded p-2 bg-white shadow">
                            <img src="${e.target.result}" class="h-24 rounded mb-1 object-cover">
                            <div class="text-xs text-gray-600 mt-1">📎 ${fileName}</div>
                        </div>`);
                    };
                    reader.readAsDataURL(file);
                } else if (fileType.startsWith('video/')) {
                    const videoURL = URL.createObjectURL(file);
                    preview.html(`
                    <div class="inline-block border rounded p-2 bg-white shadow">
                        <video controls class="h-32 rounded mb-1">
                            <source src="${videoURL}" type="${fileType}">
                        </video>
                        <div class="text-xs text-gray-600 mt-1">📎 ${fileName}</div>
                    </div>`);
                } else {
                    preview.html(`
                    <div class="inline-block border rounded p-2 bg-white shadow">
                        <div class="text-base text-gray-800">📎 ${fileName}</div>
                    </div>`);
                }
            });
        });

        function initChatEchoListener() {
            if (currentChannel) {
                currentChannel.stopListening('.ChatMessageSent');
            }

            console.log('📡 Listening on public-test channel');

            currentChannel = window.Echo.channel('public-test');

            currentChannel.listen('.ChatMessageSent', function(e) {
                const msg = e.message;
                console.log('Message received:', msg);

                const partnerId = currentUserId === parseInt(msg.sender_id) ?
                    parseInt(msg.receiver_id) :
                    parseInt(msg.sender_id);

                const latestText = msg.message.length > 40 ?
                    msg.message.slice(0, 40) + '...' :
                    msg.message;

                // Update last message preview in sidebar
                const sidebarLastMsg = $(`#last-message-text-${partnerId}`);
                if (sidebarLastMsg.length) {
                    sidebarLastMsg.text(latestText);
                } else {
                    console.warn('Sidebar last message element not found for partnerId:', partnerId);
                }

                if (currentReceiverId === partnerId) {
                    // Chat is open with this partner — append message & reset unread badge
                    appendMessageToChatBox(msg);
                    $(`#unread-count-${partnerId}`).remove();
                } else {
                    // Chat is not open — increase unread count badge
                    let unreadBadge = $(`#unread-count-${partnerId}`);

                    if (unreadBadge.length) {
                        let count = parseInt(unreadBadge.text()) || 0;
                        unreadBadge.text(count + 1);
                    } else {
                        // Create unread badge with count 1
                        const badgeHtml =
                            `<div id="unread-count-${partnerId}" class="absolute top-0 right-0 -m-1 bg-red-600 text-white text-xs px-1 rounded-full">1</div>`;
                        $(`a[data-user-id="${partnerId}"]`).append(badgeHtml);
                    }
                }
            });

            currentChannel.listen('.MessageSeenEvent', (e) => {
                console.log('MessageSeenEvent received:', e);

                // e.receiverId => jis user ke liye hai
                // Agar ye current user ka partner hai to sidebar update karo

                const partnerId = e.receiverId;

                // Remove unread count badge on sidebar for this partner
                $(`#unread-count-${partnerId}`).remove();

                // Aap chahein to yahan aur UI update kar sakte hain, jaise:
                // - Last message preview ko update karna
                // - Chat box me status update karna, etc.
            });
            window.Echo.channel('public-test')
                .listen('.UserTyping', (e) => {
                    const senderId = e.sender_id;
                    showTyping(senderId);

                    // Hide after 3 seconds
                    setTimeout(() => {
                        hideTyping(senderId);
                    }, 3000);
                });

        }

        function appendMessageToChatBox(data) {
            const isSender = data.sender_id === currentUserId;
            const alignment = isSender ? 'flex-row-reverse items-end' : 'gap-3';
            const bgClass = isSender ?
                'bg-gradient-to-tr from-sky-500 to-blue-500 text-white' :
                'bg-secondery text-black';

            const profileImage = isSender ?
                "{{ getUserProfileImage(auth()->user(), 'profile_image') }}" :
                $('#chat-box-message').data('user-avatar') || "{{ asset('assets/images/avatars/avatar-5.jpg') }}";

            let attachmentHtml = '';
            if (data.attachment_url) {
                const mime = data.attachment_mime || '';

                if (mime.startsWith('image/')) {
                    attachmentHtml = `<img src="${data.attachment_url}" class="h-24 mt-2 rounded border">`;
                } else if (mime.startsWith('video/')) {
                    attachmentHtml = `
                <video controls class="h-32 mt-2 rounded border">
                    <source src="${data.attachment_url}" type="${mime}">
                </video>`;
                } else {
                    attachmentHtml = `
                <a href="${data.attachment_url}" target="_blank"
                    class="block text-xs mt-2 underline ${isSender ? 'text-white' : 'text-blue-700'}">
                    📎 Download Attachment
                </a>`;
                }
            }

            const messageText = data.message ? data.message.replace(/\n/g, '<br>') : '';

            const html = `
        <div class="flex ${alignment} mb-2">
            <img src="${profileImage}" class="${isSender ? 'w-5 h-5' : 'w-9 h-9'} rounded-full shadow">
            <div class="px-4 py-2 rounded-[20px] max-w-sm ${bgClass}">
                ${messageText}
                ${attachmentHtml}
            </div>
        </div>
        <div class="text-center text-xs text-gray-500 mt-1 dark:text-white/70">
            ${new Date(data.created_at).toLocaleString()}
        </div>
    `;

            $('#chat-box-message').append(html);
            scrollChatToBottom();
        }

        function scrollChatToBottom() {
            const container = document.getElementById('chat-scroll-container');
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }

            const userId = window.currentChatUserId;
            if (!userId) return;
            $.ajax({
                url: '/chat/mark-seen/' + userId,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // ya JS me dynamically set karo
                },
                success: function() {
                    // Unread count badge reset karo sidebar me
                    $(`#unread-count-${userId}`).remove();
                    console.log('Messages marked as seen for user:', userId);
                },
                error: function() {
                    console.error('Failed to mark messages as seen.');
                }
            });
        }

        function showTyping(userId) {
            // $('#online-indicator-' + userId).hide();
            $('#online-text-' + userId).hide();
            $('#typing-indicator-' + userId).show();
        }

        function hideTyping(userId) {
            $('#online-indicator-' + userId).show();
            $('#online-text-' + userId).show();
            $('#typing-indicator-' + userId).hide();
        }

        $(document).on('keydown', '#message-input', function(e) {
            // If Enter is pressed without Shift
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault(); // prevent new line
                $('#send-message-btn').click(); // trigger send
            }
        });
    </script>
@endpush --}}
