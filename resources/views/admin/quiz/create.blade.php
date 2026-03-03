@extends('layouts.admin')

@section('title','Buat Quiz')

@section('content')

<form method="POST"
      action="{{ route('admin.quiz.store') }}"
      enctype="multipart/form-data">
@csrf

<div class="max-w-5xl mx-auto">

<div class="bg-white p-6 rounded-xl shadow mb-6">

<h1 class="text-2xl font-bold mb-4">Buat Quiz Baru</h1>

{{-- IMPORT GEMINI --}}
<div class="mb-6 p-4 bg-gray-50 border rounded-lg">

<label class="block mb-2 font-semibold">
Import Materi (Auto Generate Soal AI)
</label>

<input type="file"
       id="importFile"
       accept=".txt,.pdf, .docx, .pptx"
       class="w-full border p-2 rounded mb-3">

<button type="button"
        onclick="generateAI()"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
Generate Soal
</button>

<div id="loadingAI"
     class="hidden mt-3 text-blue-600 font-semibold">
⏳ Gemini sedang membuat soal...
</div>

</div>

<label class="block mb-2 font-semibold">Mata Kuliah</label>
<select name="mata_kuliah_id"
        class="w-full border p-3 rounded mb-4">
@foreach($mataKuliah as $mk)
<option value="{{ $mk->id }}">
{{ $mk->nama }}
</option>
@endforeach
</select>

<label class="block mb-2 font-semibold">Judul Quiz</label>
<input type="text"
       name="judul"
       class="w-full border p-3 rounded mb-4">

<label class="block mb-2 font-semibold">Kategori Quiz</label>
<select name="kategori"
        id="kategoriQuiz"
        class="w-full border p-3 rounded mb-4">
<option value="pre">Pre Quiz (Max 10)</option>
<option value="post">Post Quiz (Max 20)</option>
</select>

</div>

{{-- 🔥 CONTAINER PERTANYAAN --}}
<div id="questionsContainer"></div>

{{-- 🔥 TOMBOL TAMBAH MANUAL --}}
<button type="button"
        onclick="addQuestion()"
        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded mb-6">
+ Tambah Pertanyaan Manual
</button>

<br>

<button type="submit"
        class="bg-blue-600 text-white px-6 py-3 rounded-lg">
Simpan Quiz
</button>

</div>
</form>

<script>

let questionCount = 0;

function getMaxSoal(){
    let kategori = document.getElementById('kategoriQuiz').value;
    return kategori === 'pre' ? 10 : 20;
}

function addQuestion(data = null){

if(questionCount >= getMaxSoal()){
    alert("Jumlah soal sudah mencapai batas maksimal!");
    return;
}

questionCount++;

let html = `
<div class="bg-white shadow rounded-xl p-6 mb-6" id="question-${questionCount}">
<div class="flex justify-between items-center mb-3">
<h3 class="font-bold">
Pertanyaan ${questionCount}
</h3>
<button type="button"
        onclick="removeQuestion(${questionCount})"
        class="text-red-500 text-sm">
Hapus
</button>
</div>

<input type="hidden"
name="questions[${questionCount}][tipe]"
value="mcq">

<input type="text"
name="questions[${questionCount}][pertanyaan]"
value="${data ? data.pertanyaan : ''}"
class="border p-2 w-full mb-3"
placeholder="Tulis pertanyaan...">

<div id="options-${questionCount}">
</div>

<button type="button"
        onclick="addOption(${questionCount})"
        class="bg-gray-600 text-white px-3 py-1 rounded text-sm">
+ Tambah Opsi
</button>

</div>
`;

document.getElementById('questionsContainer')
.insertAdjacentHTML('beforeend', html);

// jika dari AI
if(data){
    data.options.forEach(opt=>{
        addOption(questionCount,opt);
    });
}else{
    for(let i=0;i<4;i++){
        addOption(questionCount);
    }
}

}

function addOption(qIndex,data=null){

let optionCount =
document.querySelectorAll(`#options-${qIndex} .option-item`).length;

let html = `
<div class="flex items-center mb-2 option-item">
<input type="text"
name="questions[${qIndex}][options][${optionCount}][teks]"
value="${data ? data.teks : ''}"
class="border p-2 flex-1 mr-3"
placeholder="Tulis opsi...">

<input type="checkbox"
name="questions[${qIndex}][options][${optionCount}][is_correct]"
${data && data.is_correct ? 'checked' : ''}>
<span class="ml-1 text-sm">Benar</span>
</div>
`;

document.getElementById(`options-${qIndex}`)
.insertAdjacentHTML('beforeend', html);

}

function removeQuestion(index){
document.getElementById(`question-${index}`).remove();
}

async function generateAI(){

let file = document.getElementById('importFile').files[0];
if(!file){
    alert("Upload file dulu!");
    return;
}

document.getElementById('loadingAI').classList.remove('hidden');

let formData = new FormData();
formData.append('file', file);
formData.append('kategori',
document.getElementById('kategoriQuiz').value);

try {

    let response = await fetch(
        "{{ route('admin.quiz.generate') }}",
        {
            method: "POST",
            headers:{
                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                'Accept': 'application/json'
            },
            body: formData
        }
    );

    let data = await response.json();

    console.log(data); // 🔥 DEBUG DISINI

    document.getElementById('loadingAI').classList.add('hidden');

    if(data.success){
        alert(data.message ?? "Berhasil generate soal dari Gemini");
        console.log(data);
        document.getElementById('questionsContainer').innerHTML = "";
        questionCount = 0;

        data.questions.forEach(q=>{
            addQuestion(q);
        });

    }else{
        alert(data.message ?? "Gagal generate soal dari Gemini");
        console.log(data);
    }

} catch(error){
    document.getElementById('loadingAI').classList.add('hidden');
    console.error(error);
    alert("Terjadi error saat generate");
}

}

</script>

@endsection