<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Materi;
use App\Models\Quiz;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDosen      = Dosen::count();
        $totalMatakuliah = MataKuliah::count();
        $totalMateri     = Materi::count();
        $totalQuiz       = Quiz::count();

        return view('admin.dashboard', compact(
            'totalDosen','totalMatakuliah','totalMateri','totalQuiz'
        ));
    }
}
