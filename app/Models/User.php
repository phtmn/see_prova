<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;

// use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
// class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'image',
        'district',
        'city',
        'state',
        'usertype',
        'zipcode',
        'address',
        'num',
        'whatsapp',
        'investor',
        'user_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function balance()
    {
        return $this->hasOne(Balance::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Chat::class, 'user_id', 'id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Chat::class, 'recipient_id', 'id');
    }

    public function goods()
    {
        return $this->hasMany(Good::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function collectPoints()
    {
        return $this->hasMany(CollectionPoint::class);
    }
}
