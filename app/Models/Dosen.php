<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    /**
     * Nama tabel (karena bukan plural default Laravel)
     */
    protected $table = 'dosen';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'nid',
        'nama',
        'email'
    ];

    /**
     * ===============================
     * 1 DOSEN PUNYA BANYAK MATA KULIAH
     * ===============================
     */
    public function mataKuliahs()
    {
        return $this->hasMany(
            MataKuliah::class,
            'dosen_id',   // foreign key di tabel mata_kuliah
            'id'          // primary key di tabel dosen
        );
    }

    /**
     * ===============================
     * DOSEN PUNYA BANYAK MATERI
     * (melalui mata_kuliah)
     * ===============================
     */
    public function materis()
    {
        return $this->hasManyThrough(
            Materi::class,
            MataKuliah::class,
            'dosen_id',         // FK di mata_kuliah
            'mata_kuliah_id',   // FK di materi
            'id',               // PK di dosen
            'id'                // PK di mata_kuliah
        );
    }

    /**
     * ===============================
     * DOSEN PUNYA BANYAK QUIZ
     * (melalui mata_kuliah)
     * ===============================
     */
    public function quizzes()
    {
        return $this->hasManyThrough(
            Quiz::class,
            MataKuliah::class,
            'dosen_id',
            'mata_kuliah_id',
            'id',
            'id'
        );
    }
}
