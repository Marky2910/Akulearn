<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDosen      = Dosen::count();
        $totalMatakuliah = MataKuliah::count();
        $totalMateri     = Materi::count();
        $totalQuiz       = Quiz::count();

        return view('dosen.dashboard', compact(
            'totalDosen','totalMatakuliah','totalMateri','totalQuiz'
        ));
    }
}
