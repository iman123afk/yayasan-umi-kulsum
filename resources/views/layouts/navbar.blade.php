<header x-data="{
        isOpen: false,
        activeMenu: '{{ optional(request()->route())->getName() }}'
    }" class="absolute inset-x-0 top-0 z-50 mx-auto max-w-screen-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1">
                <a href="{{ route('beranda') }}" class="-m-1.5 p-1.5">
                    <span class="sr-only">Yayasan Umi Kulsum Wonosobo</span>
                    <img class="h-12 w-auto" src="{{ asset('img/Logoyayasan.png') }}" alt="Logo Yayasan">
                </a>
            </div>

            <div class="flex lg:hidden">
                <button type="button" @click="isOpen = !isOpen"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': isOpen, 'block': !isOpen }"
                    class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        aria-hidden="true" data-slot="icon">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
            {{-- Menu Navbar Desktop --}}
            <div class="hidden lg:flex lg:gap-x-12">
            <a href="{{ route('beranda') }}"
                    :class="{ 'text-green-600': activeMenu === 'beranda', 'text-black hover:text-green-600': activeMenu !== 'beranda' }"
                    @click="activeMenu = 'beranda'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Beranda</a>

                <a href="{{ route('profile') }}"
                    :class="{ 'text-green-600': activeMenu === 'profile', 'text-black hover:text-green-600': activeMenu !== 'profile' }"
                    @click="activeMenu = 'profile'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Profil</a>

                <a href="{{ route('struktur') }}"
                    :class="{ 'text-green-600': activeMenu === 'struktur', 'text-black hover:text-green-600': activeMenu !== 'struktur' }"
                    @click="activeMenu = 'struktur'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Struktur</a>

                <a href="{{ route('galeri') }}"
                    :class="{ 'text-green-600': activeMenu === 'galeri', 'text-black hover:text-green-600': activeMenu !== 'galeri' }"
                    @click="activeMenu = 'galeri'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Galeri</a>

                <a href="{{ route('berita') }}"
                    :class="{ 'text-green-600': activeMenu === 'berita', 'text-black hover:text-green-600': activeMenu !== 'berita' }"
                    @click="activeMenu = 'berita'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Berita</a>

                <a href="{{ route('donasi') }}"
                    :class="{ 'text-green-600': activeMenu === 'donasi', 'text-black hover:text-green-600': activeMenu !== 'donasi' }"
                    @click="activeMenu = 'donasi'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Donasi</a>

                <a href="{{ route('kontak') }}"
                    :class="{ 'text-green-600': activeMenu === 'kontak', 'text-black hover:text-green-600': activeMenu !== 'kontak' }"
                    @click="activeMenu = 'kontak'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Kontak</a>

                <a href="{{ route('program') }}"
                    :class="{ 'text-green-600': activeMenu === 'program', 'text-black hover:text-green-600': activeMenu !== 'program' }"
                    @click="activeMenu = 'program'"
                    class="text-sm/6 font-semibold transition-colors duration-200">Program</a>
            </div>
    </nav>

        <!-- Mobile menu, show/hide based on menu open state. -->
        <div x-show="isOpen" class="lg:hidden" role="dialog" aria-modal="true">
            <!-- Background backdrop, show/hide based on slide-over state. -->
            <div class="fixed inset-0 z-10 bg-gray-500/75 transition-opacity" x-show="isOpen" @click="isOpen = false"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"></div>
            <div
                class="fixed inset-y-0 right-0 z-20 w-1/2 overflow-y-auto bg-white px-6 py-6 sm:ring-1 sm:ring-gray-900/10"
                x-show="isOpen" @click.away="isOpen = false"
                x-transition:enter="transform transition ease-in-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-300"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full">
                <div class="flex items-center justify-between">
                    <a href="{{ route('beranda') }}" class="-m-1.5 p-1.5">
                        <span class="sr-only">Yayasan Umi Kulsum Wonosobo</span>
                        <img class="h-8 w-auto" src="{{ asset('img/Logoyayasan.png') }}" alt="Logo Yayasan">
                    </a>
                    <button type="button" @click="isOpen = false" class="-m-2.5 rounded-md p-2.5 text-gray-700">
                        <span class="sr-only">Close menu</span>
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                        <a href="{{ route('beranda') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Beranda</a>
                        <a href="{{ route('profile') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Profil</a>
                        <a href="{{ route('struktur') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Struktur</a>
                        <a href="{{ route('galeri') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Galeri</a>
                        <a href="{{ route('berita') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Berita</a>
                        <a href="{{ route('donasi') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Donasi</a>
                        <a href="{{ route('kontak') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Kontak</a>
                        <a href="{{ route('program') }}" class="block px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50">Program</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
