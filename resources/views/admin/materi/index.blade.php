@extends('layouts.app')

@section('content')
<div class="p-8">

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Materi Pembelajaran</h1>

        <a href="{{ route('admin.materi.create') }}"
           class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700">
            + Tambah Materi
        </a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        @forelse($materis as $materi)
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition p-6">

                <h2 class="font-bold text-xl mb-2">
                    {{ $materi->judul }}
                </h2>

                <p class="text-sm text-gray-500 mb-2">
                    {{ $materi->mataKuliah->nama ?? '-' }}
                </p>

                <span class="inline-block bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
                    {{ $materi->kategori }}
                </span>

                <p class="text-gray-600 mt-4 text-sm">
                    {{ $materi->deskripsi }}
                </p>

                @if($materi->file_path)
                    <a href="{{ asset('storage/'.$materi->file_path) }}"
                       target="_blank"
                       class="block mt-4 text-blue-600 text-sm">
                        📂 Lihat File
                    </a>
                @endif

            </div>
        @empty
            <p class="text-gray-500">Belum ada materi.</p>
        @endforelse

    </div>

</div>
@endsection
