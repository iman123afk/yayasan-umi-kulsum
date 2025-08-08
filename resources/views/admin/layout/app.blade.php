<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logoBrowser.png') }}">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="h-full">
    <div x-data="{ 
        isSidebarOpen: false,
        activeMenu: '{{ request()->segment(2) ?: 'dashboard' }}',
        isSmallScreen: window.innerWidth < 1024,
        init() {
            console.log('Main app x-data initialized!');
            window.addEventListener('resize', () => {
                this.isSmallScreen = window.innerWidth < 1024;
                if (!this.isSmallScreen) { // If it becomes large screen, close sidebar
                    this.isSidebarOpen = false;
                }
            });
        },
        toggleSidebar() {
            this.isSidebarOpen = !this.isSidebarOpen;
        },
        closeSidebar() {
            this.isSidebarOpen = false;
        }
    }" class="min-h-full">

        @include('admin.layout.navbar')

        <!-- Top Global Header -->
        <div class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm h-16 lg:left-64">
            <div class="flex items-center justify-between h-full px-4 sm:px-6">
                <!-- Mobile hamburger button -->
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" @click="toggleSidebar">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                <!-- Page title -->
                <div class="flex-1 ml-4 lg:ml-0">
                                <h1 class="text-lg font-semibold text-gray-900">@yield('title')</h1>
                        </div>
                    </div>
                </div>

        <!-- Main Content Area -->
        <main class="flex-1 bg-gray-50 mt-20 lg:ml-64">
                <div class="py-6 px-4 sm:px-6 lg:px-8">
                @yield('content')
                </div>
            </main>
    </div>

    @stack('scripts')

    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build')

</body>
</html>
