<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatList extends Component
{
    public $users;

    public function mount()
    {
        $this->users = User::where('id', '!=', Auth::id())->get();
    }

    public function selectUser($userId)
    {
        $this->dispatch('chatWith', $userId); // ✅ Correct syntax
    }

    public function render()
    {
        return view('livewire.chat-list');
    }
}
