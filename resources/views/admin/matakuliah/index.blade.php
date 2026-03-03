@extends('layouts.app')
@section('title','Mata Kuliah')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Mata Kuliah</h1>

    <a href="{{ route('admin.matakuliah.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
        + Mata Kuliah
    </a>
</div>

{{-- ALERT SUCCESS --}}
@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-3">Nama Mata Kuliah</th>
                <th class="p-3 text-center">Dosen</th>
                <th class="p-3 text-center w-40">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($mataKuliahs as $mk)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3 align-middle">
                    {{ $mk->nama }}
                </td>

                <td class="p-3 text-center align-middle">
                    {{ $mk->dosen->nama ?? '-' }}
                </td>

                <td class="p-3 text-center align-middle space-x-2">

                    {{-- EDIT --}}
                    <a href="{{ route('admin.matakuliah.edit', $mk->id) }}"
                       class="inline-block px-3 py-1 rounded
                              bg-yellow-500 text-white
                              hover:bg-yellow-600 transition">
                        Edit
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ route('admin.matakuliah.destroy', $mk->id) }}"
                          method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-3 py-1 rounded
                                       bg-red-600 text-white
                                       hover:bg-red-700 transition">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-4 text-center text-gray-500">
                    Belum ada data mata kuliah.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
