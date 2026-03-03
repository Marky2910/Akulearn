@extends('layouts.app')

@section('title', 'Materi')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    Mata Kuliah: {{ $matakuliah->nama }}
</h1>

<a href="{{ route('admin.matakuliah.materi.create', $matakuliah->id) }}"
   class="bg-blue-600 text-white px-4 py-2 rounded">
    + Tambah Materi
</a>

<div class="mt-6 space-y-4">
    @foreach($materi as $m)
        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-semibold">{{ $m->judul }}</h2>
            <p class="text-gray-600">{{ $m->deskripsi }}</p>
        </div>
    @endforeach
</div>

@endsection