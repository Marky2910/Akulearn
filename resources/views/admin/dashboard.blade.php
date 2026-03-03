@extends('layouts.app')

@section('title', 'Akulearn')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- Card Total Materi -->
    <div class="flex items-center p-4 bg-blue-100 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1 hover:bg-blue-200">
        <div class="p-3 bg-blue-500 text-white rounded-full mr-4">
            <!-- Icon book -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m4 4H6a2 2 0 01-2-2V6a2 2 0 012-2h12a2 2 0 012 2v12z" />
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-blue-900">Total Materi</h2>
            <p class="text-2xl font-bold text-blue-800 mt-1">24</p>
        </div>
    </div>

    <!-- Card Total Quiz -->
    <div class="flex items-center p-4 bg-green-100 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1 hover:bg-green-200">
        <div class="p-3 bg-green-500 text-white rounded-full mr-4">
            <!-- Icon pencil -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5l4 4L7 21H3v-4L16.5 3.5z" />
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-green-900">Total Quiz</h2>
            <p class="text-2xl font-bold text-green-800 mt-1">12</p>
        </div>
    </div>

    <!-- Card Total Dosen -->
<div class="flex items-center p-4 bg-yellow-100 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1 hover:bg-yellow-200">
    <div class="p-3 bg-yellow-500 text-white rounded-full mr-4">
        <!-- Icon users (dosen) -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87
                     M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75
                     M12 14a4 4 0 00-4 4v2h8v-2a4 4 0 00-4-4z" />
        </svg>
    </div>
    <div>
        <h2 class="text-lg font-semibold text-yellow-900">Total Dosen</h2>
        <p class="text-2xl font-bold text-yellow-800 mt-1">15</p>
    </div>
</div>

<!-- Card Total Mahasiswa -->
<div class="flex items-center p-4 bg-purple-100 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1 hover:bg-purple-200">
    <div class="p-3 bg-purple-500 text-white rounded-full mr-4">
        <!-- Icon graduation cap (mahasiswa) -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 3L2 8l10 5 10-5-10-5z
                     M2 8v6l10 5 10-5V8
                     M7 10.5v4.5c0 .83 2.24 2 5 2s5-1.17 5-2v-4.5" />
        </svg>
    </div>
    <div>
        <h2 class="text-lg font-semibold text-purple-900">Total Mahasiswa</h2>
        <p class="text-2xl font-bold text-purple-800 mt-1">320</p>
    </div>
</div>


</div>
{{-- SECTION BAWAH --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

    <!-- Aktivitas Terbaru -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">Aktivitas Terbaru</h2>
        <ul class="space-y-3 text-sm">
            <li>👨‍🎓 Mahasiswa A mengerjakan Quiz UI/UX</li>
            <li>👩‍🏫 Dosen B menambahkan Materi Agile</li>
            <li>👨‍🎓 Mahasiswa C menyelesaikan Quiz Java</li>
            <li>👩‍🏫 Dosen D membuat Quiz Database</li>
        </ul>
    </div>

    <!-- Ringkasan Performa -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">Ringkasan Performa</h2>
        <div class="space-y-3">
            <div class="flex justify-between">
                <span>Rata-rata Nilai Quiz</span>
                <span class="font-semibold">78%</span>
            </div>
            <div class="flex justify-between">
                <span>Quiz Completion Rate</span>
                <span class="font-semibold text-green-600">85%</span>
            </div>
            <div class="flex justify-between">
                <span>Mahasiswa Belum Selesai</span>
                <span class="font-semibold text-red-600">48</span>
            </div>
        </div>
    </div>

</div>


{{-- QUICK ACTION --}}
<div class="mt-8 bg-white p-6 rounded-lg shadow">
    <h2 class="text-lg font-semibold mb-4">Aksi Cepat</h2>

    <div class="flex flex-wrap gap-4">
        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ Dosen</a>
        <a href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">+ Mahasiswa</a>
        <a href="#" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">+ Materi</a>
        <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">+ Quiz</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('quizChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'],
        datasets: [{
            label: 'Quiz Dikerjakan',
            data: [12, 19, 8, 15, 22],
            backgroundColor: '#3b82f6'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
