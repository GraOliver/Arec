<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Institution extends Authenticatable
{
    use HasFactory;
    protected $fillable =
    [
        'fb_link',
        'twt_link',
        'insta_link',
        'lin_link',
        'name',
        'pays',
        'adresse',
        'pays',
        'sigle',
        'date_creation',
        'description',
        'type',
        'email',
        'phone',
        'ville',
        'logo',
        'inscription_detail',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function profile():HasOne{
        return $this->hasOne(ProfileInstitution::class);
    }
}
