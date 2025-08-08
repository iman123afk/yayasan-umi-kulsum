@extends('layouts.app')

@section('title', $berita->judul . ' - Yayasan Umi Kulsum Wonosobo')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-green-600 to-green-800 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                {{ $berita->judul }}
            </h1>
            <p class="mt-6 text-lg leading-8 text-green-100">
                {{ \Carbon\Carbon::parse($berita->created_at)->locale('id')->isoFormat('D MMMM Y') }}
            </p>
        </div>
    </div>
</div>

<!-- Berita Content -->
<div class="bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <article class="prose prose-lg max-w-none">
            @if($berita->gambar)
                <div class="mb-8">
                    <img src="{{ asset('storage/' . $berita->gambar) }}" 
                         alt="{{ $berita->judul }}" 
                         class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>
            @endif
            
            <div class="mb-8">
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                    </svg>
                    <time datetime="{{ $berita->created_at->format('Y-m-d') }}">
                        {{ $berita->created_at->locale('id')->isoFormat('D MMMM Y') }}
                    </time>
                </div>
                
                <div class="prose prose-lg max-w-none">
                    {!! $berita->deskripsi !!}
                </div>
            </div>
        </article>
        
        <!-- Navigation -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="flex justify-between items-center">
                @if($previousBerita)
                    <a href="{{ route('berita.show', $previousBerita->slug) }}" 
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Berita Sebelumnya
                    </a>
                @else
                    <div></div>
                @endif
                
                <a href="{{ route('berita') }}" 
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    Kembali ke Berita
                </a>
                
                @if($nextBerita)
                    <a href="{{ route('berita.show', $nextBerita->slug) }}" 
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        Berita Selanjutnya
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <div></div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Related Berita -->
@if($relatedBeritas->count() > 0)
<div class="bg-gray-50 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl mb-6">
                Berita Terkait
            </h2>
            <p class="text-lg text-gray-600 mb-12">
                Berita lain yang mungkin menarik untuk Anda baca
            </p>
        </div>
        
        <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-none">
            <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-3">
                @foreach($relatedBeritas as $relatedBerita)
                    <article class="flex flex-col items-start">
                        <div class="relative w-full">
                            @if($relatedBerita->gambar)
                                <img src="{{ asset('storage/' . $relatedBerita->gambar) }}" 
                                     alt="{{ $relatedBerita->judul }}" 
                                     class="aspect-[16/9] w-full rounded-2xl bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]">
                            @else
                                <img src="{{ asset('img/placeholder_news.svg') }}" 
                                     alt="Default Image" 
                                     class="aspect-[16/9] w-full rounded-2xl bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]">
                            @endif
                            <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>
                        </div>
                        <div class="max-w-xl">
                            <div class="group relative">
                                <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                                    <a href="{{ route('berita.show', $relatedBerita->slug) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $relatedBerita->judul }}
                                    </a>
                                </h3>
                                <p class="mt-5 line-clamp-3 text-sm leading-6 text-gray-600">{{ Str::limit(strip_tags($relatedBerita->deskripsi), 150) }}</p>
                            </div>
                            <div class="relative mt-8 flex items-center gap-x-4">
                                <div class="text-sm leading-6">
                                    <p class="text-gray-600">
                                        <time datetime="{{ $relatedBerita->created_at->format('Y-m-d') }}">
                                            {{ $relatedBerita->created_at->locale('id')->isoFormat('D MMMM Y') }}
                                        </time>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('berita.show', $relatedBerita->slug) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-colors">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<!-- Call to Action -->
<div class="bg-green-600 py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Tetap Terhubung
            </h2>
            <p class="mt-6 text-lg leading-8 text-green-100">
                Dapatkan informasi terbaru seputar kegiatan dan program Yayasan Umi Kulsum Wonosobo
            </p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
                <a href="{{ route('berita') }}" 
                   class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-green-600 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Lihat Semua Berita
                </a>
                <a href="{{ route('kontak') }}" 
                   class="text-sm font-semibold leading-6 text-white">
                    Hubungi Kami <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
.prose img {
    @apply rounded-lg;
    max-width: 100%;
    height: auto;
}
.prose {
    @apply text-gray-700;
}
.prose h1, .prose h2, .prose h3, .prose h4 {
    @apply text-gray-900 font-semibold;
}
.prose a {
    @apply text-blue-600 hover:text-blue-700 transition-colors;
}
.prose blockquote {
    @apply border-l-4 border-gray-300 pl-4 italic;
}
</style>
@endpush