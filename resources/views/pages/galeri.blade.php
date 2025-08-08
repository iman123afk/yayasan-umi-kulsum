@extends('layouts.app')

@section('title', 'Galeri - Yayasan Umi Kulsum Wonosobo') {{-- section: title --}}

@section('content') {{-- section: content --}}

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[30vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Galeri Foto
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Dokumentasi kegiatan dan program Yayasan Umi Kulsum Wonosobo
        </p>
    </div>
</section>


<!-- Galeri Section -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="mb-12 flex flex-col items-center">

    </div>
    <div class="mx-auto max-w-5xl">
        {{-- Pastikan variabel $galeri selalu ada dan merupakan koleksi --}}
        @if(isset($galeri) && is_iterable($galeri) && $galeri->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($galeri as $item)
                    <div class="relative group overflow-hidden transform transition duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer bg-white rounded-xl border border-green-100 shadow-md">
                        <img class="w-full h-56 object-cover transition-transform duration-300 group-hover:scale-110 rounded-t-xl"
                             src="{{ asset('storage/' . $item->image_path) }}"
                             alt="{{ $item->title ?? 'Galeri' }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-t-xl"></div>
                        <div class="absolute bottom-4 left-0 right-0 flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 px-4">
                            @if($item->title)
                                <span class="text-lg font-bold text-center">{{ $item->title }}</span>
                            @endif
                            @if($item->keterangan)
                                <span class="text-sm text-gray-200 text-center">{{ $item->keterangan }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Tidak ada foto</h3>
                <p class="mt-1 text-sm text-gray-500">Belum ada foto yang dipublikasikan.</p>
            </div>
        @endif
    </div>
</section>

@endsection
