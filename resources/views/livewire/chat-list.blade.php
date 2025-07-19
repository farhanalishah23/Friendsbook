<div>
    @foreach ($users as $user)
        <a  wire:click="selectUser({{ $user->id }})" href="#"
            class="relative flex items-center gap-4 p-2 duration-200 rounded-xl hover:bg-secondery">
            <div class="relative w-14 h-14 shrink-0">
                <img src="assets/images/avatars/avatar-2.jpg" alt=""
                    class="object-cover w-full h-full rounded-full">
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1.5">
                    <div class="mr-auto text-sm text-black dark:text-white font-medium">
                        {{ $user->name ?? 'no user name' }}</div>
                    <div class="text-xs font-light text-gray-500 dark:text-white/70">02:52PM</div>
                </div>
                <div class="font-medium overflow-hidden text-ellipsis text-sm whitespace-nowrap">Photo editor needed.
                    Fix photos? 🛠️</div>
            </div>
        </a>
    @endforeach
</div>
