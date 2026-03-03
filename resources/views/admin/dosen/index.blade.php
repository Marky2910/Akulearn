@extends('layouts.app')

@section('title','List Dosen')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">List Dosen</h1>

    <a href="{{ route('admin.dosen.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
       + Tambah Dosen
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-gray-700">
            <tr class="text-left">
                <th class="p-3">NID</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Email</th>
                <th class="p-3 text-center">Mata Kuliah</th>
                <th class="p-3 text-center">Materi</th>
                <th class="p-3 text-center">Quiz</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($dosens as $d)
            <tr class="border-t hover:bg-gray-50 transition">
                <td class="p-3">{{ $d->nid }}</td>

                <td class="p-3 font-medium text-gray-800">
                    {{ $d->nama }}
                </td>

                <td class="p-3">{{ $d->email }}</td>

                <td class="p-3 text-center">
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                        {{ $d->mata_kuliahs_count }}
                    </span>
                </td>

                <td class="p-3 text-center">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                        {{ $d->materis_count }}
                    </span>
                </td>

                <td class="p-3 text-center">
                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">
                        {{ $d->quizzes_count }}
                    </span>
                </td>

                <td class="p-3 text-center space-x-2">

                    <!-- Detail -->
                    <a href="{{ route('admin.dosen.show', $d) }}"
                       class="text-blue-600 hover:underline">
                        Detail
                    </a>

                    <!-- Edit -->
                    <a href="{{ route('admin.dosen.edit', $d) }}"
                       class="text-yellow-600 hover:underline">
                        Edit
                    </a>

                    <!-- Delete -->
                    <form action="{{ route('admin.dosen.destroy', $d) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-red-600 hover:underline"
                                onclick="return confirm('Yakin mau dihapus?')">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center p-6 text-gray-500">
                    Belum ada data dosen.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $dosens->links() }}
</div>

@endsection
