@extends('layouts.admin')

@section('title','Edit Quiz')

@section('content')

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<form id="quizForm" method="POST" action="{{ route('admin.quiz.update',$quiz) }}">
@csrf
@method('PUT')

<div class="max-w-5xl mx-auto">

    {{-- BUTTON KEMBALI --}}
    <div class="mb-4">
        <a href="{{ route('admin.quiz.index') }}"
           class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow">
            ← Kembali ke Daftar Quiz
        </a>
    </div>

    {{-- HEADER --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6">

        <h1 class="text-2xl font-bold mb-4">Edit Quiz</h1>

        <label class="block mb-2 font-semibold">Mata Kuliah</label>
        <select name="mata_kuliah_id" class="w-full border p-3 rounded mb-4">
            @foreach($mataKuliah as $mk)
                <option value="{{ $mk->id }}"
                    {{ $quiz->mata_kuliah_id == $mk->id ? 'selected' : '' }}>
                    {{ $mk->nama }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2 font-semibold">Judul Quiz</label>
        <input type="text"
               name="judul"
               value="{{ $quiz->judul }}"
               class="w-full border p-3 rounded mb-4">

        <label class="block mb-2 font-semibold">Kategori Quiz</label>
        <select name="kategori" class="w-full border p-3 rounded">
            <option value="pre" {{ $quiz->kategori=='pre'?'selected':'' }}>Pre Quiz</option>
            <option value="post" {{ $quiz->kategori=='post'?'selected':'' }}>Post Quiz</option>
        </select>

    </div>

    {{-- QUESTIONS --}}
    <div id="questionsContainer">

        @foreach($quiz->questions as $qIndex => $question)

        <div class="bg-white shadow rounded-xl p-6 mb-6 question-card">

            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold">Pertanyaan {{ $qIndex+1 }}</h3>

                <button type="button"
                        onclick="removeQuestion(this)"
                        class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                    Hapus
                </button>
            </div>

            <input type="hidden"
                   name="questions[{{ $qIndex }}][id]"
                   value="{{ $question->id }}">

            <input type="text"
                   name="questions[{{ $qIndex }}][pertanyaan]"
                   value="{{ $question->pertanyaan }}"
                   class="border p-2 w-full mb-3">

            <select name="questions[{{ $qIndex }}][tipe]"
                    class="border p-2 w-full mb-3"
                    onchange="changeType(this, {{ $qIndex }})">

                <option value="mcq" {{ $question->tipe=='mcq'?'selected':'' }}>Multiple Choice</option>
                <option value="multi" {{ $question->tipe=='multi'?'selected':'' }}>Multiple Answer</option>
                <option value="tf" {{ $question->tipe=='tf'?'selected':'' }}>True / False</option>
            </select>

            <div class="options-container">
                @foreach($question->options as $oIndex => $option)

                <div class="flex items-center mb-2 p-2 rounded
                     {{ $option->is_correct ? 'bg-green-100 border border-green-400' : '' }}">

                    <input type="hidden"
                           name="questions[{{ $qIndex }}][options][{{ $oIndex }}][id]"
                           value="{{ $option->id }}">

                    <input type="text"
                           name="questions[{{ $qIndex }}][options][{{ $oIndex }}][teks]"
                           value="{{ $option->teks }}"
                           class="border p-2 flex-1 mr-3">

                    @if($question->tipe == 'mcq')
                        <input type="radio"
                               name="correct_radio_{{ $qIndex }}"
                               onclick="setRadioCorrect({{ $qIndex }}, {{ $oIndex }}); highlightCorrect(this)"
                               {{ $option->is_correct ? 'checked' : '' }}>
                    @else
                        <input type="checkbox"
                               name="questions[{{ $qIndex }}][options][{{ $oIndex }}][is_correct]"
                               value="1"
                               onclick="highlightCorrect(this)"
                               {{ $option->is_correct ? 'checked' : '' }}>
                    @endif

                    <span class="ml-1 text-sm">Benar</span>
                </div>

                @endforeach
            </div>

        </div>

        @endforeach

    </div>

    <button type="button"
            onclick="addNewQuestion()"
            class="bg-purple-600 text-white px-5 py-2 rounded-lg mb-6">
        + Tambah Pertanyaan
    </button>

    <button type="submit"
            class="bg-blue-600 text-white px-6 py-3 rounded-lg">
        Update Quiz
    </button>

</div>
</form>

<script>

let questionIndex = {{ $quiz->questions->count() }};

function removeQuestion(btn){
    btn.closest('.question-card').remove();
}

function highlightCorrect(input){

    let wrapper = input.closest('.options-container');
    let allOptions = wrapper.querySelectorAll('.flex.items-center');

    if(input.type === "radio"){
        allOptions.forEach(opt => {
            opt.classList.remove('bg-green-100','border','border-green-400');
        });
    }

    let parent = input.closest('.flex.items-center');

    if(input.checked){
        parent.classList.add('bg-green-100','border','border-green-400');
    }else{
        parent.classList.remove('bg-green-100','border','border-green-400');
    }
}

function addNewQuestion(){

    let container = document.getElementById('questionsContainer');

    let div = document.createElement('div');
    div.className = "bg-white shadow rounded-xl p-6 mb-6 question-card";

    div.innerHTML = `
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold">Pertanyaan ${questionIndex+1}</h3>
            <button type="button"
                onclick="removeQuestion(this)"
                class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                Hapus
            </button>
        </div>

        <input type="text"
            name="questions[${questionIndex}][pertanyaan]"
            class="border p-2 w-full mb-3"
            placeholder="Tulis pertanyaan">

        <select name="questions[${questionIndex}][tipe]"
            class="border p-2 w-full mb-3"
            onchange="changeType(this, ${questionIndex})">

            <option value="mcq">Multiple Choice</option>
            <option value="multi">Multiple Answer</option>
            <option value="tf">True / False</option>
        </select>

        <div class="options-container">
            ${generateOptions(questionIndex, 'mcq')}
        </div>
    `;

    container.appendChild(div);
    questionIndex++;
}

function generateOptions(qIndex, type){

    let total = type === 'tf' ? 2 : 4;
    let html = '';

    for(let i=0;i<total;i++){

        let label = type === 'tf'
            ? (i==0?'True':'False')
            : 'Opsi '+(i+1);

        html += `
        <div class="flex items-center mb-2 p-2 rounded">

            <input type="text"
                name="questions[${qIndex}][options][${i}][teks]"
                class="border p-2 flex-1 mr-3"
                value="${label}">

            ${
                type === 'mcq'
                ? `<input type="radio"
                        name="correct_radio_${qIndex}"
                        onclick="setRadioCorrect(${qIndex},${i}); highlightCorrect(this)">`
                : `<input type="checkbox"
                        name="questions[${qIndex}][options][${i}][is_correct]"
                        value="1"
                        onclick="highlightCorrect(this)">`
            }

            <span class="ml-1 text-sm">Benar</span>
        </div>
        `;
    }

    return html;
}

function changeType(select, qIndex){
    let container = select.closest('.question-card')
                          .querySelector('.options-container');

    container.innerHTML = generateOptions(qIndex, select.value);
}

function setRadioCorrect(qIndex, oIndex){

    let old = document.querySelectorAll(
        `input[name^="questions[${qIndex}][options]"][type="hidden"]`
    );
    old.forEach(el => el.remove());

    let hidden = document.createElement('input');
    hidden.type = "hidden";
    hidden.name = `questions[${qIndex}][options][${oIndex}][is_correct]`;
    hidden.value = 1;

    document.forms['quizForm'].appendChild(hidden);
}

</script>

@endsection