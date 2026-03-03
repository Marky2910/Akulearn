<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'pertanyaan',
        'tipe',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    // 🔥 TAMBAHKAN RELASI INI
    public function options()
    {
        return $this->hasMany(Option::class);
    }
}