<?php

namespace App\Models;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['user_id', 'content', 'visibility', 'enable_tips', 'is_ad'];

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected static function booted()
    {
        static::creating(function ($post) {
            $post->uuid = $post->uuid ?? (string) Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function hasImage(): bool
    {
        return $this->getMedia('images')->isNotEmpty();
    }

    public function hasVideo(): bool
    {
        return $this->getMedia('videos')->isNotEmpty();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function isLikedBy($user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function ad()
    {
        return $this->hasOne(Ad::class);
    }

    public function scopeActive()
    {
        return $this->where('status', true);
    }

    public function scopeVisibleToUser($query, $user = null)
    {
        $user = $user ?? auth()->user();

        return $query->where(function ($q) use ($user) {
            $q->where('is_ad', 0) // always include normal posts
                ->orWhere(function ($ads) use ($user) {
                    $ads->where('is_ad', 1)
                        ->where(function ($inner) use ($user) {
                            // show all ads to the owner or only active to others
                            if ($user) {
                                $inner->where('user_id', $user->id)
                                    ->orWhere('status', 1);
                            } else {
                                $inner->where('status', 1);
                            }
                        });
                });
        });
    }
}
