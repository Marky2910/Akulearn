<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::with('mataKuliah')->latest()->get();

        return view('admin.materi.index', compact('materis'));
    }

    public function create()
    {
        $matakuliahs = MataKuliah::all();
        return view('admin.materi.create', compact('matakuliahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string',
            'file' => 'nullable|file|max:20480'
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->store('materi_files', 'public');
        }

        Materi::create($validated);

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi berhasil ditambahkan');
    }

    public function destroy(Materi $materi)
    {
        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus');
    }
}
