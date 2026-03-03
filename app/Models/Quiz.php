<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quiz';

    protected $fillable = [
        'mata_kuliah_id',
        'judul',
        'kategori', // WAJIB ADA
    ];

    /**
     * Quiz milik 1 Mata Kuliah
     */
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    /**
     * 1 Quiz punya banyak Question
     */
    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }
    // ACCESSOR KATEGORI LABEL
public function getKategoriLabelAttribute()
{
    return match ($this->kategori) {
        'pre' => 'Pre Quiz',
        'post' => 'Post Quiz',
        default => '-',
    };
}
}