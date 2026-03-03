<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    // =====================
    // INDEX
    // =====================
    public function index()
    {
        $mataKuliahs = MataKuliah::with('dosen')->latest()->get();
        return view('admin.matakuliah.index', compact('mataKuliahs'));
    }

    // =====================
    // CREATE
    // =====================
    public function create()
    {
        $dosens = Dosen::all();
        return view('admin.matakuliah.create', compact('dosens'));
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'dosen_id' => 'required|exists:dosen,id', // FIXED
        ]);

        MataKuliah::create($validated);

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    // =====================
    // SHOW
    // =====================
    public function show(MataKuliah $matakuliah)
    {
        $matakuliah->load('dosen', 'materis', 'quizzes'); // FIXED
        return view('admin.matakuliah.show', compact('matakuliah'));
    }

    // =====================
    // EDIT
    // =====================
    public function edit(MataKuliah $matakuliah)
    {
        $dosens = Dosen::all();
        return view('admin.matakuliah.edit', compact('matakuliah', 'dosens'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, MataKuliah $matakuliah)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'dosen_id' => 'required|exists:dosen,id', // FIXED
        ]);

        $matakuliah->update($validated);

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui');
    }

    // =====================
    // DELETE
    // =====================
    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }

    // =====================
    // TAMBAH MATERI
    // =====================
    public function tambahMateri(Request $request, MataKuliah $matakuliah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
        ]);

        $matakuliah->materis()->create([
            'judul'     => $validated['judul'],
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Materi berhasil ditambahkan');
    }

    // =====================
    // TAMBAH QUIZ
    // =====================
    public function tambahQuiz(Request $request, MataKuliah $matakuliah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
        ]);

        $matakuliah->quizzes()->create([
            'judul' => $validated['judul'],
        ]);

        return back()->with('success', 'Quiz berhasil ditambahkan');
    }
}
