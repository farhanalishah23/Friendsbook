   <div class="flex-1">

       <!-- chat heading -->
       <div
           class="flex items-center justify-between gap-2 w- px-6 py-3.5 z-10 border-b dark:border-slate-700 uk-animation-slide-top-medium">

           <div class="flex items-center sm:gap-4 gap-2">

               <!-- toggle for mobile -->
               <button type="button" class="md:hidden" uk-toggle="target: #side-chat ; cls: max-md:-translate-x-full">
                   <ion-icon name="chevron-back-outline" class="text-2xl -ml-4"></ion-icon>
               </button>

               <div class="relative cursor-pointer max-md:hidden" uk-toggle="target: .rightt ; cls: hidden">
                   <img src="{{ getUserProfileImage($user, 'profile_image') ?: asset('assets/images/avatars/avatar-5.jpg') }}"
                       alt="" class="w-8 h-8 rounded-full shadow">
                   @php
                       use App\Models\User;

                       $isOnline = User::where('id', $user->id)->where('status', 1)->first();
                   @endphp

                   @if ($isOnline)
                       <div class="relative">
                           {{-- Typing indicator container --}}
                           <div id="chat-status-{{ $user->id }}">
                               {{-- Online badge (green dot) --}}
                               <div id="online-indicator-{{ $user->id }}"
                                   class="w-2 h-2 bg-teal-500 rounded-full absolute right-0 bottom-0 m-px"></div>
                           </div>
                       </div>
                   @else
                       {{-- Offline badge (gray dot) --}}
                       <div class="w-2 h-2 bg-gray-500 rounded-full absolute right-0 bottom-0 m-px"></div>
                   @endif


               </div>
               <div class="cursor-pointer" uk-toggle="target: .rightt ; cls: hidden">
                   <div class="text-base font-bold"> {{ $user->name ?? 'no user name' }}</div>


                   @if ($isOnline)
                       {{-- Typing... text --}}
                       <div id="typing-indicator-{{ $user->id }}" class="text-sm text-gray-500 italic px-3 hidden">
                           Typing...
                       </div>
                       <div id="online-text-{{ $user->id }}" class="text-xs text-green-500 font-semibold">Online</div>
                   @else
                       <div class="text-xs text-gray-400 font-semibold">Offline</div>
                   @endif
               </div>

           </div>

           <div class="flex items-center gap-2">
               <button type="button" class="button__ico">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-6 h-6">
                       <path fill-rule="evenodd"
                           d="M2 3.5A1.5 1.5 0 013.5 2h1.148a1.5 1.5 0 011.465 1.175l.716 3.223a1.5 1.5 0 01-1.052 1.767l-.933.267c-.41.117-.643.555-.48.95a11.542 11.542 0 006.254 6.254c.395.163.833-.07.95-.48l.267-.933a1.5 1.5 0 011.767-1.052l3.223.716A1.5 1.5 0 0118 15.352V16.5a1.5 1.5 0 01-1.5 1.5H15c-1.149 0-2.263-.15-3.326-.43A13.022 13.022 0 012.43 8.326 13.019 13.019 0 012 5V3.5z"
                           clip-rule="evenodd" />
                   </svg>
               </button>
               <button type="button" class="hover:bg-slate-100 p-1.5 rounded-full">
                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                       stroke="currentColor" class="w-6 h-6">
                       <path stroke-linecap="round"
                           d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                   </svg>
               </button>
               <button type="button" class="hover:bg-slate-100 p-1.5 rounded-full"
                   uk-toggle="target: .rightt ; cls: hidden">
                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                       stroke="currentColor" class="w-6 h-6">
                       <path stroke-linecap="round" stroke-linejoin="round"
                           d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                   </svg>
               </button>
           </div>

       </div>

       <!-- chats bubble -->
       <div id="chat-scroll-container"
           class="w-full p-5 py-10 overflow-y-auto md:h-[calc(100vh-204px)] h-[calc(100vh-195px)]">

           <div class="py-10 text-center text-sm lg:pt-8">
               <img src="{{ getUserProfileImage($user, 'profile_image') ?: asset('assets/images/avatars/avatar-5.jpg') }}"
                   class="w-24 h-24 rounded-full mx-auto mb-3" alt="">
               <div class="mt-8">
                   <div class="md:text-xl text-base font-medium text-black dark:text-white">
                       {{ $user->name ?? 'no user name' }}
                   </div>
                   <div class="text-gray-500 text-sm   dark:text-white/80"> @ {{ $user->name ?? 'no user name' }} </div>
               </div>
               <div class="mt-3.5">
                   <a href="timeline.html"
                       class="inline-block rounded-lg px-4 py-1.5 text-sm font-semibold bg-secondery">View
                       profile</a>
               </div>
           </div>
           <div class="text-sm font-medium space-y-6">
               <div id="chat-box-message" data-receiver-id="{{ $user->id }}" data-user-avatar="{{ $user->getFirstMediaUrl('profile_image')}}">
                   @foreach ($messages as $message)
                       @if ($message->sender_id === auth()->id())
                           <!-- Sent Message -->
                           <div class="flex gap-2 flex-row-reverse items-end">
                               <img src="{{ getUserProfileImage(Auth::user(), 'profile_image') }}" alt=""
                                   class="w-5 h-5 rounded-full shadow">
                               <div
                                   class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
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
                                               <video src="{{ $attachmentUrl }}" controls
                                                   class="h-32 rounded border"></video>
                                           @else
                                               <a href="{{ $attachmentUrl }}" target="_blank"
                                                   class="text-xs underline text-white">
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
                            {{-- @php
                            dump($user->getFirstMediaUrl('profile_image'));
                            @endphp --}}
                               <img src="{{  $user->getFirstMediaUrl('profile_image') ?: asset('assets/images/avatars/avatar-5.jpg') }}" alt=""
                                        class="w-9 h-9 rounded-full shadow">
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
                                               <video src="{{ $attachmentUrl }}" controls
                                                   class="h-32 rounded border"></video>
                                           @else
                                               <a href="{{ $attachmentUrl }}" target="_blank"
                                                   class="text-xs underline text-blue-700 dark:text-white">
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

                   {{-- @include('user.messages.messages', ['messages' => $messages, 'user' => $user]) --}}
               </div>



           </div>
           {{-- <div class="text-sm font-medium space-y-6">

               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> Hi, I’m John </div>
               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-5 h-5 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       I’m Lisa. welcome John</div>
               </div>

               <!-- time -->
               <div class="flex justify-center ">
                   <div class="font-medium text-gray-500 text-sm dark:text-white/70">
                       April 8,2023,6:30 AM
                   </div>
               </div>

               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> I’m selling a photo of a
                       sunset. It’s a print on canvas, signed by the photographer. Do you like it? 😊 </div>
               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-4 h-4 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       Wow, it’s beautiful. How much ? 😍 </div>
               </div>

               <!-- sent media-->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-4 h-4 rounded-full shadow">

                   <a class="block rounded-[18px] border overflow-hidden" href="#">
                       <div class="max-w-md">
                           <div class="max-w-full relative w-72">
                               <div class="relative" style="padding-bottom: 57.4286%">
                                   <div class="w-full h-full absolute inset-0">
                                       <img src="assets/images/product/product-2.jpg" alt=""
                                           class="block max-w-full max-h-52 w-full h-full object-cover">
                                   </div>
                               </div>
                           </div>
                       </div>
                   </a>

               </div>

               <!-- time -->
               <div class="flex justify-center ">
                   <div class="font-medium text-gray-500 text-sm dark:text-white/70">
                       April 8,2023,6:30 AM
                   </div>
               </div>


               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> I’m glad you like it. I’m
                       asking for $200 🤑</div>
               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-5 h-5 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       $200? Too steep. Can you lower the price a bit? 😕</div>
               </div>

               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> Well, I can’t go too low
                       because I paid a lot. But I’m willing to negotiate. What’s your offer? 🤔 </div>

               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-5 h-5 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       Sorry, can’t pay more than $150. 😅</div>
               </div>

               <!-- time -->
               <div class="flex justify-center ">
                   <div class="font-medium text-gray-500 text-sm dark:text-white/70">
                       April 8,2023,6:30 AM
                   </div>
               </div>

               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> $150? Too low. Photo worth
                       more. 😬</div>
               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-5 h-5 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       Too high. I Can’t . How about $160? Final offer. 😬 </div>
               </div>

               <!-- received -->
               <div class="flex gap-3">
                   <img src="assets/images/avatars/avatar-2.jpg" alt="" class="w-9 h-9 rounded-full shadow">
                   <div class="px-4 py-2 rounded-[20px] max-w-sm bg-secondery"> Fine, fine. You’re hard to
                       please. I’ll take $160, but only because I like you. 😍</div>
               </div>

               <!-- sent -->
               <div class="flex gap-2 flex-row-reverse items-end">
                   <img src="assets/images/avatars/avatar-3.jpg" alt="" class="w-5 h-5 rounded-full shadow">
                   <div
                       class="px-4 py-2 rounded-[20px] max-w-sm bg-gradient-to-tr from-sky-500 to-blue-500 text-white shadow">
                       Great, thank you. I appreciate it. I love this photo and can’t wait to hang it. 😩
                   </div>
               </div>

           </div> --}}

       </div>
       <div id="attachment-preview-area" class="mt-3 px-3"></div>
       <!-- sending message area -->
       <div class="flex items-center md:gap-4 gap-2 md:p-3 p-2 overflow-hidden">

           <div id="message__wrap" class="flex items-center gap-2 h-full dark:text-white -mt-1.5">

               <button type="button" class="shrink-0">
                   <ion-icon class="text-3xl flex" name="add-circle-outline"></ion-icon>
               </button>
               <div class="dropbar pt-36 h-60 bg-gradient-to-t via-white from-white via-30% from-30% dark:from-slate-900 dark:via-900"
                   uk-drop="stretch: x; target: #message__wrap ;animation:  slide-bottom ;animate-out: true; pos: top-left; offset:10 ; mode: click ; duration: 200">

                   <div class="sm:w-full p-3 flex justify-center gap-5"
                       uk-scrollspy="target: > button; cls: uk-animation-slide-bottom-small; delay: 100;repeat:true">

                       {{-- <button type="button"
                           class="bg-sky-50 text-sky-600 border border-sky-100 shadow-sm p-2.5 rounded-full shrink-0 duration-100 hover:scale-[1.15] dark:bg-dark3 dark:border-0">
                           <ion-icon class="text-3xl flex" name="image"></ion-icon>
                       </button> --}}


                       <input type="file" id="attachment-input" class="hidden"
                           accept="image/*,video/*,.pdf,.doc,.docx">



                       <button type="button" id="upload-attachment-btn"
                           class="bg-green-50 text-green-600 border border-green-100 p-2.5 rounded-full hover:scale-110">
                           <ion-icon class="text-3xl" name="images"></ion-icon>
                           <span class="text-xs">Upload</span>
                       </button>


                       {{-- <button type="button" id="upload-attachment-btn">
    Upload
</button> --}}


                       {{-- <button type="button"
                           class="bg-pink-50 text-pink-600 border border-pink-100 shadow-sm p-2.5 rounded-full shrink-0 duration-100 hover:scale-[1.15] dark:bg-dark3 dark:border-0">
                           <ion-icon class="text-3xl flex" name="document-text"></ion-icon>
                       </button>
                       <button type="button"
                           class="bg-orange-50 text-orange-600 border border-orange-100 shadow-sm p-2.5 rounded-full shrink-0 duration-100 hover:scale-[1.15] dark:bg-dark3 dark:border-0">
                           <ion-icon class="text-3xl flex" name="gift"></ion-icon>
                       </button> --}}


                   </div>

               </div>

               {{-- <button type="button" class="shrink-0">
                   <ion-icon class="text-3xl flex" name="happy-outline"></ion-icon>
               </button> --}}
               {{-- <div class="dropbar p-2"
                   uk-drop="stretch: x; target: #message__wrap ;animation: uk-animation-scale-up uk-transform-origin-bottom-left ;animate-out: true; pos: top-left ; offset:2; mode: click ; duration: 200 ">

                   <div class="sm:w-60 bg-white shadow-lg border rounded-xl  pr-0 dark:border-slate-700 dark:bg-dark3">

                       <h4 class="text-sm font-semibold p-3 pb-0">Send Imogi</h4>

                       <div class="grid grid-cols-5 overflow-y-auto max-h-44 p-3 text-center text-xl">

                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😊 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🤩 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😎</div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🥳 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😂 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🥰 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😡 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😊 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🤩 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😎</div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🥳 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😂 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🥰 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😡 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🤔 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😊 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🤩 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😎</div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               🥳 </div>
                           <div
                               class="hover:bg-secondery p-1.5 rounded-md hover:scale-125 cursor-pointer duration-200">
                               😂 </div>

                       </div>


                   </div>

               </div> --}}

           </div>

           <div class="relative flex-1">
               <div id="attachment-preview" class="flex flex-wrap gap-2 mt-2"></div>

               <!-- Textarea -->
               <textarea id="message-input" class="w-full resize-none bg-secondery rounded-full px-4 p-2 mt-2"
                   placeholder="Write your message" rows="1"></textarea>

               <!-- Send button -->
               <button type="button" id="send-message-btn" data-receiver-id="{{ $user->id }}"
                   class="text-white p-2 absolute right-0 top-0">
                   <ion-icon name="send-outline" class="text-xl"></ion-icon>
               </button>

           </div>

           {{-- <button type="button" class="flex h-full dark:text-white">
               <ion-icon class="text-3xl flex -mt-3" name="heart-outline"></ion-icon>
           </button> --}}

       </div>

   </div>

   <div class="rightt w-full h-full absolute top-0 right-0 z-10 hidden transition-transform">
       <div
           class="w-[360px] border-l shadow-lg h-screen bg-white absolute right-0 top-0 uk-animation-slide-right-medium delay-200 z-50 dark:bg-dark2 dark:border-slate-700">

           <div class="w-full h-1.5 bg-gradient-to-r to-purple-500 via-red-500 from-pink-500 -mt-px"></div>

           <div class="py-10 text-center text-sm pt-20">
               <img src="assets/images/avatars/avatar-3.jpg" class="w-24 h-24 rounded-full mx-auto mb-3"
                   alt="">
               <div class="mt-8">
                   <div class="md:text-xl text-base font-medium text-black dark:text-white">
                       {{ $user->name ?? 'no user name' }}
                   </div>
                   <div class="text-gray-500 text-sm mt-1 dark:text-white/80">@ {{ $user->name ?? 'no user name' }}
                   </div>
               </div>
               <div class="mt-5">
                   <a href="timeline.html"
                       class="inline-block rounded-full px-4 py-1.5 text-sm font-semibold bg-secondery">View
                       profile</a>
               </div>
           </div>

           <hr class="opacity-80 dark:border-slate-700">

           <ul class="text-base font-medium p-3">
               <li>
                   <div class="flex items-center gap-5 rounded-md p-3 w-full hover:bg-secondery">
                       <ion-icon name="notifications-off-outline" class="text-2xl"></ion-icon> Mute
                       Notification
                       <label class="switch cursor-pointer ml-auto"> <input type="checkbox" checked><span
                               class="switch-button !relative"></span></label>
                   </div>
               </li>
               <li> <button type="button" class="flex items-center gap-5 rounded-md p-3 w-full hover:bg-secondery">
                       <ion-icon name="flag-outline" class="text-2xl"></ion-icon> Report </button></li>
               <li> <button type="button" class="flex items-center gap-5 rounded-md p-3 w-full hover:bg-secondery">
                       <ion-icon name="settings-outline" class="text-2xl"></ion-icon> Ignore messages </button>
               </li>
               <li> <button type="button" class="flex items-center gap-5 rounded-md p-3 w-full hover:bg-secondery">
                       <ion-icon name="stop-circle-outline" class="text-2xl"></ion-icon> Block </button> </li>
               <li> <button type="button"
                       class="flex items-center gap-5 rounded-md p-3 w-full hover:bg-red-50 text-red-500">
                       <ion-icon name="trash-outline" class="text-2xl"></ion-icon> Delete Chat </button>
               </li>
           </ul>

           <!-- close button -->
           <button type="button" class="absolute top-0 right-0 m-4 p-2 bg-secondery rounded-full"
               uk-toggle="target: .rightt ; cls: hidden">
               <ion-icon name="close" class="text-2xl flex"></ion-icon>
           </button>

       </div>

       <!-- overly -->
       <div class="bg-slate-100/40 backdrop-blur absolute w-full h-full dark:bg-slate-800/40"
           uk-toggle="target: .rightt ; cls: hidden"></div>

   </div>
