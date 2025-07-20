<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;  // add this
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSeenEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $receiverId;  // jis user ko notify karna hai

    public function __construct($receiverId)
    {
        $this->receiverId = $receiverId;
    }

    public function broadcastOn()
    {
        return new Channel('public-test');
    }

    public function broadcastAs()
    {
        return 'MessageSeenEvent';
    }

    // Agar aap koi extra data bhejna chahte ho
    public function broadcastWith()
    {
        return ['receiverId' => $this->receiverId];
    }
}
