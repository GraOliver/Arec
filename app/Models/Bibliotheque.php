<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bibliotheque extends Model
{
    use HasFactory;
    protected $fillable =
    [
        'titre',
        'telechargeable',
        'acces_type',
        'description',
        'photo',
        'langue',
        'cible',
        'prix',
        'video',
        'pdf',
        'proprio_type',
        'proprio_id'
    ];
    public function proprio(): BelongsTo
    {
        if ($this->proprio_type == 'user') {
            return $this->belongsTo(User::class)->where('type', 'user');
        } else {
            return $this->belongsTo(Institution::class)->where('type', 'institution');
        }
    }
    public function video(): HasMany
    {
        return $this->hasMany(VideoModel::class);
    }
    public function isUserProprioCheck($proprioTye = 'isUser')
    {
        return $proprioTye == 'isUser' ?  true : false;
    }

    public function payant()
    {
        return $this->prix > 0;
    }
    public function like()
    {
        return Like::where('liked_type', 'bibliothque')->where('liked_id', $this->id);
    }
    public function vue(){
        return vues::where('vued_type', 'bibliothque')->where('vued_id', $this->id);
    }
    public function download(){
        return download::where('downloaded_type', 'bibliothque')->where('downloader_id', $this->id);
    }
    public function buy(){
        return buy::where('buyed_type', 'bibliothque')->where('buyer_id', $this->id);
    }
    
}
