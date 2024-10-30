<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BibliothequeInstitution extends Model
{
    use HasFactory;
    protected $fillable=[
        'bibliotheque_id',
        'institution_id'
    ];
}
