<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login • Akulearn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-sm bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">Login Admin</h1>

        {{-- Error --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email"
                       name="email"
                       autofocus
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-300"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password"
                       name="password"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-300"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 transition">
                LOGIN
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-4">
            Belum punya akun? <a href="#" class="text-blue-600 hover:underline">Daftar</a>
        </p>
    </div>

</body>
</html>
