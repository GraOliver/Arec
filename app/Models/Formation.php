<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;
    protected $fillable =
    [
        'nom',
        'description',
        'objectifs',
        'but',
        'prerecquis',
        'outil',
        'attente',
        'langue',
        'cible',
        'prix',
        'style',
        'lieu',
        'lien',
        'temps',
        'video',
        'audio',
        'pdf',
        'proprio_type',
        'proprio_id',
        'debut',
        'fin',
    ];
}
