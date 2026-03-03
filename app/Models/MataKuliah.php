<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'dosen_id',
        'nama'
    ];

    /**
     * Mata Kuliah milik 1 Dosen
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    /**
     * 1 Mata Kuliah punya banyak Materi
     */
    public function materis()
    {
        return $this->hasMany(Materi::class, 'mata_kuliah_id');
    }

    /**
     * 1 Mata Kuliah punya banyak Quiz
     */
    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'mata_kuliah_id');
    }
}
