<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\Channel; // ✅ Correct one
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message;

        Log::info('ChatMessageSent event dispatched', [
            'sender_id' => $message->sender_id,
            'receiver_id' => $message->receiver_id,
            'content' => $message->message,
        ]);
    }

    public function broadcastOn()
    {
        Log::info('Broadcasting on channel: chat.' . $this->message->receiver_id);
      return new Channel('public-test'); // Not PrivateChannel
    }

    public function broadcastWith()
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'sender_id' => $this->message->sender_id,
                'receiver_id' => $this->message->receiver_id,
                'profile_image'=>$this->message->getFirstMediaUrl('profile_image'),
                'message' => $this->message->message,
                'created_at' => $this->message->created_at->toDateTimeString(),
                'attachment_url' => $this->message->getFirstMediaUrl('attachments'),
                'attachment_mime' => optional($this->message->getFirstMedia('attachments'))->mime_type,
            ]
        ];
    }

    public function broadcastAs()
    {
        return 'ChatMessageSent';
    }
}