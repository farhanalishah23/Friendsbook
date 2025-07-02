<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Transaction extends Model implements HasMedia
{
    use  InteractsWithMedia;
    protected $fillable = [
        'user_id',
        'account_holder_id',
        'transaction_id',
        'type',
        'amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function accountHolder()
    {
        return $this->belongsTo(User::class, 'account_holder_id');
    }
}
