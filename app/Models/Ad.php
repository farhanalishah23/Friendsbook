<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = ['post_id', 'target_url', 'button_text', 'country', 'state', 'cities'];

    protected $casts = [
        'cities' => 'array'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function getCitiesList(): array
    {
        return array_filter((array) $this->cities);
    }

    public function getCitiesString(): string
    {
        return implode(', ', (array) $this->cities);
    }
}
