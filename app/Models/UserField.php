<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserField extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'username',
        'balance',
        'enable_tips',
        'country',
        'state',
        'cities',
    ];

    protected $casts = [
        'enable_tips' => 'boolean',
        'cities' => 'array',
    ];

    public function getFormattedBalanceAttribute()
    {
        return '$' . number_format($this->balance, 2);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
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
