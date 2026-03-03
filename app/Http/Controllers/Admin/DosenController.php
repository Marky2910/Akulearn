<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * ===============================
     * LIST DOSEN
     * ===============================
     */
    public function index()
    {
        $dosens = Dosen::withCount([
            'mataKuliahs',
            'materis',
            'quizzes'
        ])
        ->latest()
        ->paginate(10);

        return view('admin.dosen.index', compact('dosens'));
    }

    /**
     * ===============================
     * FORM CREATE
     * ===============================
     */
    public function create()
    {
        return view('admin.dosen.create');
    }

    /**
     * ===============================
     * STORE DATA
     * ===============================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nid'   => 'nullable|string|max:50',
            'email' => 'required|email|unique:dosen,email',
        ]);

        Dosen::create($validated);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil ditambahkan.');
    }

    /**
     * ===============================
     * SHOW DETAIL DOSEN
     * ===============================
     */
    public function show(Dosen $dosen)
    {
        $dosen->load([
            'mataKuliahs.materis',
            'mataKuliahs.quizzes'
        ]);

        return view('admin.dosen.show', compact('dosen'));
    }

    /**
     * ===============================
     * FORM EDIT
     * ===============================
     */
    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    /**
     * ===============================
     * UPDATE DATA
     * ===============================
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nid'   => 'nullable|string|max:50',
            'email' => 'required|email|unique:dosen,email,' . $dosen->id,
        ]);

        $dosen->update($validated);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil diperbarui.');
    }

    /**
     * ===============================
     * DELETE DOSEN
     * ===============================
     */
    public function destroy(Dosen $dosen)
    {
        // Cek apakah masih punya mata kuliah
        if ($dosen->mataKuliahs()->count() > 0) {
            return redirect()
                ->route('admin.dosen.index')
                ->with('error', 'Dosen tidak bisa dihapus karena masih memiliki mata kuliah.');
        }

        $dosen->delete();

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil dihapus.');
    }

    /**
     * ===============================
     * TAMBAH MATA KULIAH KE DOSEN
     * ===============================
     */
    public function tambahMatkul(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $dosen->mataKuliahs()->create([
            'nama' => $validated['nama'],
        ]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }
}
