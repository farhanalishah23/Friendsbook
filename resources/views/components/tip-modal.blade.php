@props(['post'])

@if ($post->enable_tips)
    <div id="tip-modal-{{ $post->uuid }}" class="hidden lg:p-20" uk-modal>
        <div
            class="uk-modal-dialog tt relative overflow-hidden mx-auto bg-white shadow-xl rounded-lg md:w-[520px] w-full dark:bg-dark2">

            <!-- Modal Header -->
            <div class="text-center py-4 border-b mb-0 dark:border-slate-700">
                <h2 class="text-sm font-medium text-black dark:text-white">Send a Tip</h2>

                <!-- Close Button -->
                <button type="button" class="button-icon absolute top-0 right-0 m-2.5 uk-modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="space-y-5 mt-3 p-4">
                <!-- Balance Display -->
                <div class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-slate-800/40 rounded-lg">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-slate-700">
                        <ion-icon name="wallet-outline" class="text-2xl text-blue-600 dark:text-white"></ion-icon>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 dark:text-white/70">Your Wallet Balance</div>
                        <div class="text-base font-semibold text-black dark:text-white">
                            <span
                                id="user-balance-{{ $post->uuid }}">{{ auth()->user()->fields->formatted_balance }}</span>
                        </div>
                    </div>
                </div>


                <!-- Tip Amount Input -->
                <input type="number" id="tip-amount-{{ $post->uuid }}"
                    class="w-full !text-black placeholder:!text-black !bg-white !border-transparent focus:!border-transparent focus:!ring-transparent !font-normal !text-base dark:!text-white dark:placeholder:!text-white dark:!bg-slate-800"
                    placeholder="$ Tip Amount" min="0.01" step="0.01">
            </div>

            <!-- Modal Footer -->
            <div class="p-5 flex justify-end items-center gap-2">
                <button type="button"
                    class="bg-gray-100 text-gray-600 dark:bg-slate-700 dark:text-white py-2 px-6 text-sm rounded-full uk-modal-close">
                    Cancel
                </button>
                <button type="button"
                    class="send-tip-button button bg-blue-500 text-white py-2 px-6 text-sm rounded-full"
                    data-post-id="{{ $post->uuid }}" data-user-id="{{ $post->user->id }}">
                    Send
                </button>
            </div>
        </div>
    </div>
@endif
