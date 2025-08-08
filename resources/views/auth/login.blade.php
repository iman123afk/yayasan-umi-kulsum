<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DPC Gerindra</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-md p-8 w-full max-w-md">
        <div class="flex justify-center mb-6">
            <img src="{{ asset('img/LogoBrowser.png') }}" alt="Logo Yayasan Umi Kulsum Wonosobo" class="h-16">
        </div>

        <h1 class="text-2xl font-bold text-center text-gray-900 mb-8">Login Admin</h1>

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <input type="email"
                       name="email"
                       placeholder="Email"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500"
                       required>
            </div>

            <div class="mb-4">
                <input type="password"
                       name="password"
                       placeholder="Password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500"
                       required>
            </div>

            <div class="mb-6">
                <label class="inline-flex items-center">
                    <input type="checkbox"
                           name="remember"
                           class="rounded border-gray-300 text-red-600 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-200">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
