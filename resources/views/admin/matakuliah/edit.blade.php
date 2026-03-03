@extends('layouts.app')
@section('title','Edit Mata Kuliah')

@section('content')

<h1 class="text-xl font-bold mb-4">Edit Mata Kuliah</h1>

<form action="{{ route('admin.matakuliah.update', $matakuliah) }}"
      method="POST"
      class="bg-white p-6 rounded shadow">

    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Nama Mata Kuliah</label>
        <input type="text"
               name="nama"
               value="{{ old('nama', $matakuliah->nama) }}"
               class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4">
        <label class="block mb-1">Dosen</label>
        <select name="dosen_id"
                class="w-full border rounded px-3 py-2">
            @foreach($dosens as $dosen)
                <option value="{{ $dosen->id }}"
                    {{ $matakuliah->dosen_id == $dosen->id ? 'selected' : '' }}>
                    {{ $dosen->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded">
        Update
    </button>

</form>

@endsection
