<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Yayasan Umi Kulsum Wonosobo</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logoBrowser.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/logoBrowser.png') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">
    @include('layouts.navbar')

    @yield('header')

    <main class="pt-24">
        @yield('content')
    </main>

    @include('layouts.footer')

    <!-- Additional Scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
