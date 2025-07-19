<?php

namespace App\Models;

use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Message extends Model
{
    use InteractsWithMedia;

    protected $fillable = ['sender_id', 'receiver_id', 'message'];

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
