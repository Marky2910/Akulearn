@extends('layouts.app')

@section('content')
<div class="p-8 max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Tambah Materi Pembelajaran
        </h1>
        <p class="text-gray-500 mt-2">
            Upload file dan buat materi seperti platform e-learning modern
        </p>
    </div>

    <form action="{{ route('admin.materi.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-8 rounded-2xl shadow-lg space-y-6">

        @csrf

        {{-- Mata Kuliah --}}
        <div>
            <label class="block font-semibold mb-2">Mata Kuliah</label>
            <select name="mata_kuliah_id"
                    class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($matakuliahs as $mk)
                    <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Judul --}}
        <div>
            <label class="block font-semibold mb-2">Judul Materi</label>
            <input type="text"
                   name="judul"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500"
                   placeholder="Contoh: Pengenalan Laravel">
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block font-semibold mb-2">Kategori</label>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="radio" name="kategori" value="Video">
                    🎥 Video
                </label>

                <label class="flex items-center gap-2">
                    <input type="radio" name="kategori" value="Dokumen">
                    📄 Dokumen
                </label>

                <label class="flex items-center gap-2">
                    <input type="radio" name="kategori" value="Presentasi">
                    📊 Presentasi
                </label>
            </div>
        </div>

        {{-- Upload File --}}
        <div>
            <label class="block font-semibold mb-2">Upload File</label>
            <input type="file"
                   name="file"
                   class="w-full p-3 border-2 border-dashed rounded-xl">
            <p class="text-sm text-gray-400 mt-2">
                Support: PDF, Word, Excel, PPT, MP4, dll (Max 20MB)
            </p>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="deskripsi"
                      rows="4"
                      class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div class="flex justify-end gap-4 pt-4">
            <a href="{{ route('admin.materi.index') }}"
               class="px-6 py-2 rounded-xl border">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
                Simpan Materi
            </button>
        </div>

    </form>
</div>
@endsection
