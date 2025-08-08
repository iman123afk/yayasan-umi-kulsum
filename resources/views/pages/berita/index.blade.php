@extends('layouts.app')

@section('title', 'Berita - Yayasan Umi Kulsum Wonosobo')

@section('content')

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[30vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Berita Yayasan
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Informasi terbaru seputar kegiatan dan program Yayasan Umi Kulsum Wonosobo
        </p>
    </div>
</section>


<!-- Berita Section -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
    <div class="mb-12 flex flex-col items-center">

    </div>
    <div class="mx-auto max-w-6xl">
        @if($beritas->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($beritas as $berita)
                    <div class="bg-white rounded-xl border border-green-100 shadow-md overflow-hidden transform transition duration-300 hover:-translate-y-2 hover:shadow-xl flex flex-col">
                        @if($berita->gambar)
                            <img class="w-full h-48 object-cover rounded-t-xl" src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" loading="lazy">
                        @else
                            <img class="w-full h-48 object-cover rounded-t-xl" src="{{ asset('img/placeholder_news.svg') }}" alt="Default Image" loading="lazy">
                        @endif
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="text-lg font-bold text-green-700 mb-2 line-clamp-2">{{ $berita->judul }}</h3>
                            <div class="flex items-center text-xs text-gray-500 mb-2">
                                <span>{{ $berita->created_at->locale('id')->isoFormat('D MMMM Y') }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-3">{{ Str::limit(strip_tags($berita->deskripsi), 150) }}</p>
                            <a href="{{ route('berita.show', $berita->slug) }}" class="inline-block px-4 py-2 bg-green-600 text-white text-sm font-bold rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-colors mt-auto">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Pagination -->
            <div class="mt-16">
                {{ $beritas->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Tidak ada berita</h3>
                <p class="mt-1 text-sm text-gray-500">Belum ada berita yang dipublikasikan.</p>
            </div>
        @endif
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush

<style>
    .custom-footer-spacing {
        margin-top: 35px; /* Atur sesuai kebutuhan */
    }
</style>


