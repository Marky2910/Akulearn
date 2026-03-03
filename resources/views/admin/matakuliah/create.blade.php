@extends('layouts.app')

@section('title','Tambah Mata Kuliah')

@section('content')

<div class="max-w-xl bg-white p-6 rounded shadow">

    <h1 class="text-xl font-bold mb-4">Tambah Mata Kuliah</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.matakuliah.store') }}" method="POST">
        @csrf

        <!-- Nama Mata Kuliah -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Mata Kuliah</label>
            <input type="text"
                   name="nama"
                   value="{{ old('nama') }}"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Contoh: Animasi Komputer"
                   required>
        </div>

        <!-- Dosen -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Dosen Pengampu</label>
            <select name="dosen_id"
                    class="w-full border rounded px-3 py-2"
                    required>
                <option value="">-- Pilih Dosen --</option>
                @foreach($dosens as $d)
                    <option value="{{ $d->id }}">
                        {{ $d->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.matakuliah.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>

    </form>
</div>

@endsection
