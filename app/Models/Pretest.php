<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pretest extends Model
{
    protected $fillable = ['id_pertemuan', 'judul_kuis'];

    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class, 'id_pertemuan');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_pretest');
    }
}