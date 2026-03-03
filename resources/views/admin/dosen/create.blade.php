@extends('layouts.app')

@section('title','Tambah Dosen')

@section('content')
<div class="max-w-xl bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-6">Tambah Dosen</h2>

    <form method="POST" action="{{ route('admin.dosen.store') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Dosen</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                class="w-full bg-transparent border-0 border-b-2 border-gray-300
                       focus:border-blue-600 focus:ring-0 py-2"
                placeholder="Masukkan nama dosen">
            @error('nama')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- NID --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">NID</label>
            <input
                type="text"
                name="nid"
                value="{{ old('nid') }}"
                class="w-full bg-transparent border-0 border-b-2 border-gray-300
                       focus:border-blue-600 focus:ring-0 py-2"
                placeholder="Masukkan NID dosen">
            @error('nid')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full bg-transparent border-0 border-b-2 border-gray-300
                       focus:border-blue-600 focus:ring-0 py-2"
                placeholder="Masukkan email dosen">
            @error('email')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.dosen.index') }}"
               class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </form>

</div>
@endsection
