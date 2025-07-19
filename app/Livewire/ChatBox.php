<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use Livewire\Component;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Auth;

class ChatBox extends Component
{
    public $receiverId = null;
    public $receiver;
    public $messages; // This will be a Collection
    public $messageText = '';

    protected $listeners = ['chatWith' => 'loadChat', 'messageReceived'];

    public function loadChat($id)
    {
        $this->receiverId = $id;
        $this->receiver = User::find($id);
        $this->messages = Message::where(function ($query) use ($id) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $id);
        })->orWhere(function ($query) use ($id) {
            $query->where('sender_id', $id)->where('receiver_id', Auth::id());
        })->orderBy('created_at')->get(); // this is a Collection
    }

    public function sendMessage()
    {
        // $this->validate([
        //     'messageText' => 'required|string|max:1000',
        // ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->receiverId,
            'message' => $this->messageText,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        // Push to Collection
       $this->messages->push((object) $message); // works fine

        $this->messageText = '';
    }

    public function messageReceived($message)
    {
        if ($this->receiverId == $message['sender_id']) {
            // cast to object if needed
            $this->messages->push((object) $message);
        }
    }

    public function render()
    {
        return view('livewire.chat-box');
    }
}
