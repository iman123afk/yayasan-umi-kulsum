@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="relative flex flex-col items-center justify-center text-center min-h-[60vh] py-16 bg-gradient-to-br from-green-50 via-white to-green-100 overflow-hidden">
        <div class="absolute left-0 top-0 w-64 h-64 bg-green-200 rounded-full opacity-30 blur-2xl -z-1"></div>
        <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
        <div class="relative z-10 max-w-2xl mx-auto">
            <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
                Selamat Datang di <span class="text-green-600">Yayasan Umi Kulsum Wonosobo</span>
            </h1>
            <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
                Membangun generasi unggul dan berakhlak mulia melalui program pendidikan, sosial, dan keagamaan untuk kemajuan masyarakat Wonosobo.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('profile') }}" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-white rounded-lg bg-gradient-to-r from-green-600 to-green-400 shadow-lg hover:from-green-700 hover:to-green-500 focus:ring-4 focus:ring-green-200 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Kenali Kami
                </a>
                <a href="{{ route('donasi') }}" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-green-700 bg-white border border-green-400 rounded-lg shadow-lg hover:bg-green-50 focus:ring-4 focus:ring-green-100 transition">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
                    Dukung Program
                </a>
            </div>
        </div>
    </section>



    <!-- Program Unggulan Section (disamakan dengan profil) -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="mb-12 flex flex-col items-center">
            <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-3 flex items-center gap-2">
                <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
                Program yang Kami Jalankan
            </h2>
            <p class="text-base md:text-lg text-gray-700 text-center max-w-2xl">
                Setiap donasi dan dukungan Anda akan digunakan untuk mendukung program-program unggulan kami
            </p>
        </div>
        <div class="flex flex-wrap justify-center gap-6">
            <div class="bg-white rounded-xl border-2 border-green-200 shadow-md px-8 py-6 flex flex-col items-center w-56 hover:-translate-y-2 hover:shadow-xl transition group">
                <div class="bg-green-100 p-3 rounded-full mb-3">
                    <svg class="h-7 w-7 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-base md:text-lg font-bold text-green-800 text-center group-hover:text-green-600 transition">Program Santunan</h3>
            </div>
            <div class="bg-white rounded-xl border-2 border-green-200 shadow-md px-8 py-6 flex flex-col items-center w-56 hover:-translate-y-2 hover:shadow-xl transition group">
                <div class="bg-green-100 p-3 rounded-full mb-3">
                    <svg class="h-7 w-7 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6zm2 2h4v2H8V6zm0 4h4v2H8v-2z"/></svg>
                </div>
                <h3 class="text-base md:text-lg font-bold text-green-800 text-center group-hover:text-green-600 transition">Pendidikan Non Formal</h3>
            </div>
            <div class="bg-white rounded-xl border-2 border-green-200 shadow-md px-8 py-6 flex flex-col items-center w-56 hover:-translate-y-2 hover:shadow-xl transition group">
                <div class="bg-green-100 p-3 rounded-full mb-3">
                    <svg class="h-7 w-7 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M17.657 16.657A8 8 0 1116.657 17.657l2.829 2.829a1 1 0 01-1.414 1.414l-2.829-2.829z"/></svg>
                </div>
                <h3 class="text-base md:text-lg font-bold text-green-800 text-center group-hover:text-green-600 transition">Program Kesehatan</h3>
            </div>
            <div class="bg-white rounded-xl border-2 border-green-200 shadow-md px-8 py-6 flex flex-col items-center w-56 hover:-translate-y-2 hover:shadow-xl transition group">
                <div class="bg-green-100 p-3 rounded-full mb-3">
                    <svg class="h-7 w-7 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884zM18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                </div>
                <h3 class="text-base md:text-lg font-bold text-green-800 text-center group-hover:text-green-600 transition">Wakaf Tunai</h3>
            </div>
        </div>
        <div class="flex justify-center mt-8">
            <a href="{{ route('program') }}" class="inline-flex items-center gap-2 px-7 py-3 text-base font-bold text-white bg-green-600 border border-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-100 transition">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                Selengkapnya tentang Program
            </a>
        </div>
    </section>


    {{-- Berita Section --}}
    <div class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 flex flex-col items-center">
                <div class="inline-flex flex-col items-center">

                    <h2 class="text-2xl font-bold text-gray-800">Kabar Berita</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($berita_terbaru as $berita)
                <div class="bg-white rounded-lg shadow-md overflow-hidden transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    @if($berita->gambar)
                        <img class="w-full h-48 object-cover" src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" loading="lazy">
                    @else
                        <img class="w-full h-48 object-cover" src="{{ asset('img/placeholder_news.svg') }}" alt="Default Image" loading="lazy">
                    @endif
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ $berita->judul }}</h3>
                        <div class="flex items-center text-xs text-gray-500 mb-2">
                            <span>{{ \Carbon\Carbon::parse($berita->created_at)->locale('id')->isoFormat('D MMMM Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit(strip_tags($berita->deskripsi), 100) }}</p>
                        <a href="{{ route('berita.show', $berita->slug) }}" class="inline-block px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-colors">
                            Selengkapnya
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('berita') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-colors">
                    Berita Lainnya
                    <svg class="w-3 h-3 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Galeri Section --}}

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ isOpen: false, currentImage: '' }">
            <div class="mb-12 flex flex-col items-center">
                <h2 class="text-2xl font-bold text-gray-800 relative pb-2">
                    Dokumentasi Kegiatan
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($galeri as $item)
                <div class="relative group overflow-hidden transform transition duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer"
                     @click="if ('{{ asset('storage/' . $item->image_path) }}') { currentImage = '{{ asset('storage/' . $item->image_path) }}'; isOpen = true; }">
                    <img class="w-full h-52 object-cover transition-transform duration-300 group-hover:scale-110"
                         src="{{ asset('storage/' . $item->image_path) }}"
                         alt="{{ $item->title ?? 'Galeri' }}" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-2 left-0 right-0 flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 px-4">
                        <span class="text-lg font-semibold text-center">{{ $item->title }}</span>
                        @if(!empty($item->keterangan))
                            <span class="text-sm text-gray-200 text-center">{{ $item->keterangan }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
            </div>



            <div class="text-center mt-8">
                <a href="{{ route('galeri') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-colors">
                    Foto Lainnya
                    <svg class="w-3 h-3 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>


    {{-- Call to Action Section --}}


        <div class="h-20"></div>
        <div class="relative flex flex-col items-center justify-center text-center">
            <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
            <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
            <div class="relative z-10 w-full flex flex-col items-center justify-center max-w-2xl mx-auto">
                <h2 class="mb-4 text-3xl md:text-4xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg text-center">
                    Dukung Program Yayasan
                </h2>
                <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium text-center">
                    Jadilah bagian dari perubahan positif bersama Yayasan Umi Kulsum Wonosobo. Dukung dan sebarkan kebaikan untuk masa depan yang lebih cerah.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-100 transition">
                        <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-1"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l-5 4-5-4"/></svg>
                        Hubungi Kami
                    </a>
                    <a href="{{ route('donasi') }}" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-green-700 border border-green-600 rounded-lg hover:bg-green-50 focus:ring-4 focus:ring-green-100 transition">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
                        Dukung Program
                    </a>
                </div>
            </div>
        </div>
        <div class="h-10"></div>



@endsection
