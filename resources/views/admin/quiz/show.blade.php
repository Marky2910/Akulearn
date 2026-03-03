@extends('layouts.admin')

@section('title','Detail Quiz')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- HEADER QUIZ --}}
    <div class="bg-white shadow rounded-xl p-6 mb-6">

        <h1 class="text-2xl font-bold mb-2">
            {{ $quiz->judul }}
        </h1>

        <p class="mb-1">
            <span class="font-semibold">Mata Kuliah:</span>
            {{ $quiz->mataKuliah->nama ?? '-' }}
        </p>

        <p class="mb-1">
            <span class="font-semibold">Kategori:</span>
            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                {{ $quiz->kategori === 'pre' 
                    ? 'bg-green-100 text-green-700 border border-green-300' 
                    : 'bg-blue-100 text-blue-700 border border-blue-300' }}">
                
                {{ $quiz->kategori_label }}
            </span>
        </p>

        <p class="mt-2 text-sm text-gray-500">
            Total Soal: {{ $quiz->questions->count() }}
        </p>

    </div>

    {{-- LIST PERTANYAAN --}}
    @forelse($quiz->questions as $index => $question)

        <div class="bg-white shadow rounded-xl p-6 mb-6">

            <h3 class="font-bold text-lg mb-3">
                Pertanyaan {{ $index + 1 }}
            </h3>

            <p class="mb-4">
                {{ $question->pertanyaan }}
            </p>

            <p class="text-sm text-gray-500 mb-3">
                Tipe:
                <span class="font-semibold uppercase">
                    {{ $question->tipe }}
                </span>
            </p>

            @if($question->options->count())

                <div class="space-y-2">
                    @foreach($question->options as $option)

                        <div class="flex items-center p-3 rounded-lg
                            {{ $option->is_correct ? 'bg-green-100 border border-green-400' : 'bg-gray-50' }}">

                            <span class="flex-1">
                                {{ $option->teks }}
                            </span>

                            @if($option->is_correct)
                                <span class="text-green-700 font-bold text-sm">
                                    ✔ Jawaban Benar
                                </span>
                            @endif

                        </div>

                    @endforeach
                </div>

            @endif

        </div>

    @empty

        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">
                Belum ada pertanyaan dalam quiz ini.
            </p>
        </div>

    @endforelse

    <div class="mt-6">
        <a href="{{ route('admin.quiz.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">
           ← Kembali
        </a>
    </div>

</div>

@endsection