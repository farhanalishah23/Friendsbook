<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // ✅ Required
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;

class MessageSent implements ShouldBroadcast // ✅ This line is missing in your current code
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message->load('sender');
    }

    // ✅ This defines the private channel the receiver is listening on
    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->message->receiver_id);
    }

    // ✅ This customizes what data is sent with the broadcast

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'sender_id' => $this->message->sender_id,
            'sender' => $this->message->sender->name,
            'created_at' => $this->message->created_at->diffForHumans(),
        ];
    }

    // ✅ Optional, lets you use a custom event name like 'message.sent'
    public function broadcastAs()
    {
        return 'message.sent';
    }
}
