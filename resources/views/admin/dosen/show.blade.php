@extends('layouts.app')

@section('title','Detail Dosen')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold mb-2">{{ $dosen->nama }}</h1>
    <p><strong>NID:</strong> {{ $dosen->nid }}</p>
    <p><strong>Email:</strong> {{ $dosen->email }}</p>
</div>

{{-- Mata Kuliah --}}
<div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">Mata Kuliah</h2>
    <ul class="bg-white rounded shadow p-4">
        @forelse($dosen->mataKuliahs as $mk)
            <li class="border-b py-2">{{ $mk->nama }}</li>
        @empty
            <li class="text-gray-500">Belum ada mata kuliah</li>
        @endforelse
    </ul>
</div>

{{-- Materi --}}
<div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">Materi</h2>
    <ul class="bg-white rounded shadow p-4">
        @forelse($dosen->materis as $materi)
            <li class="border-b py-2">{{ $materi->judul }}</li>
        @empty
            <li class="text-gray-500">Belum ada materi</li>
        @endforelse
    </ul>
</div>

{{-- Quiz --}}
<div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">Quiz</h2>
    <ul class="bg-white rounded shadow p-4">
        @forelse($dosen->quizzes as $quiz)
            <li class="border-b py-2">{{ $quiz->title }}</li>
        @empty
            <li class="text-gray-500">Belum ada quiz</li>
        @endforelse
    </ul>
</div>

<a href="{{ route('admin.dosen.index') }}"
   class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
   Kembali
</a>

@endsection
