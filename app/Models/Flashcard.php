<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    protected $fillable = ['id_modul', 'front', 'back'];

    // Relasi ke Modul
    public function modul()
    {
        return $this->belongsTo(Modul::class, 'id_modul');
    }

    // Relasi ke progress belajar siswa
    public function progress()
    {
        return $this->hasMany(FlashcardProgress::class, 'id_flashcard');
    }
}