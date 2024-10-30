<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;
    protected $fillable =
    [
        'liked_type',
        'liked_id',
        'liker_type',
        'liker_type',
    ];
}
