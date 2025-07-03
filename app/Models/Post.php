<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['user_id', 'content', 'visibility'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function hasImage(): bool
    {
        return $this->getMedia('images')->isNotEmpty();
    }

    public function hasVideo(): bool
    {
        return $this->getMedia('videos')->isNotEmpty();
    }
}
