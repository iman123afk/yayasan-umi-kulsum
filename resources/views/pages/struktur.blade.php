@extends('layouts.app')

@section('title', 'Struktur Organisasi - Yayasan Umi Kulsum Wonosobo')

@section('content')

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[30vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Struktur Organisasi
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Kenali tim pengurus Yayasan Umi Kulsum Wonosobo yang berkomitmen untuk kemajuan masyarakat
        </p>
    </div>
</section>


<!-- Struktur Section Sederhana dengan Foto -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-24 mb-24">
    <div class="flex flex-col items-center justify-center">
        <div class="w-full flex flex-col items-center">
            <a href="https://drive.google.com/file/d/1OISVT8p1G22X5G4rfaBXU9oSknHBqS7c/view?usp=sharing" target="_blank" rel="noopener" class="block mb-4">
                <img src="https://drive.google.com/thumbnail?id=1OISVT8p1G22X5G4rfaBXU9oSknHBqS7c" alt="Struktur Organisasi Yayasan Umi Kulsum Wonosobo" class="rounded-2xl shadow-lg border border-green-200 w-full max-w-5xl h-auto hover:shadow-2xl transition" style="min-width:320px; min-height:320px;" />
            </a>
            <p class="text-sm text-gray-500 text-center">Klik gambar untuk memperbesar/melihat detail struktur organisasi.</p>
        </div>
    </div>
</section>





@endsection
