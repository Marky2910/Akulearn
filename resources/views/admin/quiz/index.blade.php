@extends('layouts.admin')

@section('title','Quiz')

@section('content')

<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Daftar Quiz</h1>
    <a href="{{ route('admin.quiz.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
       + Tambah Quiz
    </a>
</div>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Judul</th>
            <th>Mata Kuliah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($quiz as $q)
        <tr class="border-t text-center">
            <td class="p-2">{{ $q->judul }}</td>
            <td>{{ $q->mataKuliah->nama ?? '-' }}</td>
            <td class="space-x-2">
                <a href="{{ route('admin.quiz.show',$q) }}" class="text-green-600">Lihat</a>
                <a href="{{ route('admin.quiz.edit',$q) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.quiz.destroy',$q) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
