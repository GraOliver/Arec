<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'job',
        'fb_link',
        'twt_link',
        'insta_link',
        'lin_link',
        'pays',
        'apropos',
        'type_de_compte',
        'prenom',
        'email',
        'phone',
        'password',
        'centre_interet',
        'ville',
        'adresse',
        'sexe',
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
        'password' => 'hashed',
    ];
    public function institut(): HasMany
    {
        return $this->hasMany(Institution::class);
    }
    public function bibliotheque(): HasMany
    {
        return $this->hasMany(Bibliotheque::class);
    }
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }
}
