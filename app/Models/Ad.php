<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = ['post_id', 'target_url', 'button_text'];
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
