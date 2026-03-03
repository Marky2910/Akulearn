<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body
    x-data="{ sidebarOpen: false, logoutModal: false }"
    :class="{ 'overflow-hidden': sidebarOpen || logoutModal }"
    class="flex h-screen bg-gray-100 text-gray-800">

    <!-- SIDEBAR -->
    <aside
        class="fixed md:static inset-y-0 left-0 w-64 bg-white shadow-lg z-30 transform
               md:translate-x-0 transition-transform duration-300"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        <div class="p-4 text-xl font-bold border-b">
            Admin Panel
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-200">📊 Dashboard</a>
            <a href="{{ route('admin.matakuliah.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">📘 Mata Kuliah</a>
            <a href="{{ route('admin.materi.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">📚 Materi</a>
            <a href="{{ route('admin.quiz.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">📝 Quiz</a>
            <a href="{{ route('admin.progress.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">📈 Progress</a>
            <a href="{{ route('admin.dosen.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">👥 Dosen</a>

            <hr class="my-4">

            <button
                @click="logoutModal = true"
                type="button"
                class="w-full text-left px-4 py-2 rounded text-red-600 hover:bg-red-100">
                🚪 Logout
            </button>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <header class="flex items-center justify-between bg-white shadow-md p-4 md:hidden">
            <button @click="sidebarOpen = true" class="text-gray-700">
                ☰
            </button>
            <h1 class="text-lg font-bold">@yield('title')</h1>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <!-- Overlay -->
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black bg-opacity-30 z-20 md:hidden"
        x-transition>
    </div>

    <!-- Logout Modal -->
    <div
        x-show="logoutModal"
        x-cloak
        class="fixed inset-0 z-40 flex items-center justify-center"
        x-transition>

        <div class="absolute inset-0 bg-black bg-opacity-40"
             @click="logoutModal = false">
        </div>

        <div
            @click.away="logoutModal = false"
            class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 z-50">

            <h2 class="text-lg font-semibold mb-4">Konfirmasi Logout</h2>

            <p class="text-gray-600 mb-6">
                Apakah Anda yakin ingin keluar?
            </p>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    @click="logoutModal = false"
                    class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">
                    Batal
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">
                        Ya, Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
