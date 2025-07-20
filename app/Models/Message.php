<?php

namespace App\Models;

use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Message extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['sender_id', 'receiver_id', 'message','status'];

    // protected $dispatchesEvents = [
    //     'created' => MessageSent::class,
    // ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
