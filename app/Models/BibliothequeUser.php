<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BibliothequeUser extends Model
{
    use HasFactory;
    protected $fillable=[
        'bibliotheque_id',
        'user_id'
    ];
}
