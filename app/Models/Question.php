<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'id_pretest', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'
    ];

    public function pretest()
    {
        return $this->belongsTo(Pretest::class, 'id_pretest');
    }
}