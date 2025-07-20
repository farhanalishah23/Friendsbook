<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\JobVacancyAd;
use App\Models\BoatJetSkisAd;
use App\Models\InvestorWantedAd;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function fields()
    {
        return $this->hasOne(UserField::class);
    }

    public function scopeNotAdmin($query)
    {
        return $query->WhereHas('roles', function ($query) {
            $query->where('name', '!=', 'admin');
        });
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposits()
    {
        return $this->transactions()->whereIn('type', ['deposit', 'deposit_for_withdrawal']);
    }

    public function withdrawals()
    {
        return $this->transactions()->where('type', 'withdrawal');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

 public function sender()
{
    return $this->hasMany(Message::class, 'sender_id');
}

public function receiver()
{
    return $this->hasMany(Message::class, 'receiver_id');
}
}
