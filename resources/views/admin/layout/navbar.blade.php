<!-- Backdrop -->
<div x-show="isSidebarOpen"
     class="fixed inset-0 bg-gray-900/80 lg:hidden"
     @click="closeSidebar"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>

  <!-- Sidebar -->
<div x-show="isSidebarOpen || !isSmallScreen"
     class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform lg:transform-none lg:opacity-100 duration-200"
     :class="{'translate-x-0 ease-out': isSidebarOpen, '-translate-x-full ease-in': !isSidebarOpen}"
     x-transition:enter="transition ease-in-out duration-300"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in-out duration-300"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full">

    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 bg-white">
        <div class="flex items-center">
            <img class="h-8 w-auto" src="{{ asset('img/Logoyayasan.png') }}" alt="Logo Yayasan Umi Kulsum Wonosobo">
        </div>
        <button @click="closeSidebar" class="lg:hidden text-gray-500 hover:text-gray-600" aria-label="Tutup Sidebar">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto">
        <div class="px-3 py-4">
            <div class="space-y-1">
                <!-- Dashboard -->
      <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-red-500' : 'text-gray-400' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
        </svg>
                    Dashboard
      </a>

                <!-- Homepage Settings -->


                <!-- Galeri -->
      <a href="{{ route('admin.galeri.index') }}"
                   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.galeri.*') ? 'text-red-500' : 'text-gray-400' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
                    Galeri
      </a>

                <!-- Berita -->
      <a href="{{ route('admin.berita.index') }}"
                   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.berita.*') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.berita.*') ? 'text-red-500' : 'text-gray-400' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
        </svg>
                    Berita
      </a>

                <!-- Kontak -->
      <a href="{{ route('admin.kontak.index') }}"
                   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.kontak.index') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.kontak') ? 'text-red-500' : 'text-gray-400' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
                    Kontak
      </a>
                @if(Auth::user() && Auth::user()->role === 'super_admin')
                <!-- User Management -->
      <a href="{{ route('admin.usermanagement.index') }}"
                   class="flex items-center px-4 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.usermanagement.*') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-50' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.usermanagement.*') ? 'text-red-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6 5.87v-2a4 4 0 00-3-3.87m6 5.87a4 4 0 00-3-3.87m0 0V4a4 4 0 00-8 0v12m8 0a4 4 0 00-3-3.87" />
                    </svg>
                    User Management
      </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- User Profile -->
    <div class="border-t border-gray-200 p-4">
        <div x-data="{ isOpen: false }" id="profile-dropdown-container" class="relative">
            <button @click="isOpen = !isOpen" @click.stop
                    class="flex items-center w-full text-left space-x-3 px-2 py-2 rounded-lg hover:bg-gray-100">
                @if(Auth::user()->photo)
                    <img class="h-8 w-8 rounded-full object-cover"
                         src="{{ asset('storage/' . Auth::user()->photo) }}"
                         alt="{{ Auth::user()->name }}">
                @else
                <img class="h-8 w-8 rounded-full bg-gray-50"
                     src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                         alt="Placeholder Foto Profil">
                @endif
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</div>
        </div>
                <svg class="h-5 w-5 text-gray-400" :class="{'rotate-180': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

            <!-- Dropdown -->
            <div x-show="isOpen"
                 @click.away="isOpen = false"
                 class="absolute bottom-full left-0 right-0 mb-2 w-full bg-white rounded-lg shadow-lg border border-gray-200 py-1">
                <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
                    Profil
                </a>
                <div class="border-t border-gray-200 my-1"></div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
                    <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                        <svg class="mr-3 h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
          </form>
      </div>
    </div>
  </div>
</div>

{{-- Alpine.js Breakpoints Store script dipindahkan ke resources/js --}}
{{--
<script>
  document.addEventListener('alpine:init', () => {
    Alpine.store('breakpoints', {
        isSmallScreen: window.innerWidth < 1024,
        init() {
            window.addEventListener('resize', () => {
                this.isSmallScreen = window.innerWidth < 1024;
            });
        }
    });
});
</script>
--}}
