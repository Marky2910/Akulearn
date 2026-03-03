<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine JS -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- IMPORTANT: Prevent x-show flicker -->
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

    <!-- ================= SIDEBAR ================= -->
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

            <!-- Logout Button -->
            <button
                @click="logoutModal = true"
                type="button"
                class="w-full text-left px-4 py-2 rounded text-red-600 hover:bg-red-100">
                🚪 Logout
            </button>
        </nav>
    </aside>
    <!-- =========================================== -->

    <!-- ================= MAIN ================= -->
    <div class="flex-1 flex flex-col">

        <!-- Top Bar (Mobile) -->
        <header class="flex items-center justify-between bg-white shadow-md p-4 md:hidden">
            <button @click="sidebarOpen = true" class="text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <h1 class="text-lg font-bold">@yield('title')</h1>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>
    <!-- ========================================== -->

    <!-- Sidebar Overlay -->
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black bg-opacity-30 z-20 md:hidden"
        x-transition>
    </div>

    <!-- ================= LOGOUT MODAL ================= -->
    <div
        x-show="logoutModal"
        x-cloak
        class="fixed inset-0 z-40 flex items-center justify-center"
        x-transition>

        <!-- Background -->
        <div
            class="absolute inset-0 bg-black bg-opacity-40"
            @click="logoutModal = false">
        </div>

        <!-- Modal Box -->
        <div
            @click.away="logoutModal = false"
            class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 z-50"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90">

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-red-100 text-red-600">
                    ⚠️
                </div>
                <h2 class="text-lg font-semibold">
                    Konfirmasi Logout
                </h2>
            </div>

            <p class="text-gray-600 mb-6">
                Apakah Anda yakin ingin keluar dari akun admin?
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
    <!-- ================================================= -->

</body>
</html>
