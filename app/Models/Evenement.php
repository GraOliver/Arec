<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;
    protected $fillable =
    [
        'titre',
        'description',
        'cible',
        'video',
        'audio',
        'pdf',
        'proprio_type',
        'proprio_id',
        'debut',
        'fin',
    ];
}
