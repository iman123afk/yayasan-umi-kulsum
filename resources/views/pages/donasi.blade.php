@extends('layouts.app')

@section('title', 'Donasi - Yayasan Umi Kulsum Wonosobo')

@section('content')

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[30vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Dukung Program Kami
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Bersama kita bisa memberikan dampak positif bagi masyarakat Wonosobo melalui program pendidikan dan sosial
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center mt-6">
            <a href="#cara-donasi" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-100 transition">
                <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
                Cara Donasi
            </a>
            <a href="#laporan-donasi" class="inline-flex items-center justify-center px-7 py-3 text-base font-bold text-green-700 border border-green-600 rounded-lg hover:bg-green-50 focus:ring-4 focus:ring-green-100 transition">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                Laporan Donasi
            </a>
        </div>
    </div>
</section>

<!-- Program Donasi Section -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="mb-12 flex flex-col items-center">
        <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-3 flex items-center gap-2">
            <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
            Program yang Kami Jalankan
        </h2>
        <p class="text-base md:text-lg text-gray-700 text-center max-w-2xl">
            Setiap donasi Anda akan digunakan untuk mendukung program-program unggulan kami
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
    </div>
</section>

</div>


<!-- Section: Cara Donasi Modern -->
<section id="cara-donasi" class="relative py-20 bg-green-50 overflow-hidden mt-20">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-200 rounded-full opacity-30 blur-2xl -z-10"></div>
    <div class="absolute right-0 bottom-0 w-64 h-64 bg-green-300 rounded-full opacity-20 blur-2xl -z-10"></div>
    <div class="mx-auto max-w-4xl text-center mb-12">
        <h2 class="text-4xl font-extrabold tracking-tight text-green-800 sm:text-5xl mb-6">Cara Donasi</h2>
        <p class="text-lg text-green-700 mb-8">Donasi Anda sangat berarti! Pilih metode donasi yang paling mudah dan nyaman untuk Anda.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl border border-green-200 shadow-lg p-8 flex flex-col items-center hover:-translate-y-2 hover:shadow-2xl transition group">
            <div class="bg-green-100 p-4 rounded-full mb-4">
                <svg class="h-8 w-8 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6zm2 2h4v2H8V6zm0 4h4v2H8v-2z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-green-800 mb-2">Transfer Bank</h3>
            <p class="text-gray-600 text-center">Bank BRI<br><span class="font-semibold">011201002386300</span><br>a.n. Yayasan Umi Kulsum Wonosobo</p>
        </div>
        <div class="bg-white rounded-2xl border border-green-200 shadow-lg p-8 flex flex-col items-center hover:-translate-y-2 hover:shadow-2xl transition group">
            <div class="bg-green-100 p-4 rounded-full mb-4">
                <svg class="h-8 w-8 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884zM18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-green-800 mb-2">E-Wallet</h3>
            <p class="text-gray-600 text-center">Dana / OVO / GoPay<br><span class="font-semibold"> 082144441573</span><br>a.n. Admin Yayasan Umi Kulsum</p>
        </div>
        <div class="bg-white rounded-2xl border border-green-200 shadow-lg p-8 flex flex-col items-center hover:-translate-y-2 hover:shadow-2xl transition group">
            <div class="bg-green-100 p-4 rounded-full mb-4">
                <svg class="h-8 w-8 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M17.657 16.657A8 8 0 1116.657 17.657l2.829 2.829a1 1 0 01-1.414 1.414l-2.829-2.829z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-green-800 mb-2">Donasi Langsung</h3>
            <p class="text-gray-600 text-center">Kantor Yayasan Umi Kulsum<br>Prumbanan RT 01 RW 04, Purwojati, Kertek, Wonosobo.</p>
        </div>
    </div>
</section>



<!-- Laporan Donasi via WhatsApp -->
<section id="laporan-donasi" class="max-w-2xl mx-auto text-center py-20">
    <h2 class="text-3xl font-bold tracking-tight text-green-800 sm:text-4xl mb-4 flex items-center justify-center gap-2">
        <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 01.88 7.903A5.5 5.5 0 1112 6.5c.338 0 .67.03.995.086"/></svg>
        Laporan Donasi
    </h2>
    <p class="text-lg text-green-700 mb-8">
        Setelah melakukan donasi, Anda dapat mengirimkan bukti transfer dan laporan donasi melalui WhatsApp. Tim kami akan segera memverifikasi dan mengucapkan terima kasih atas kebaikan Anda.
    </p>
    <a href="https://wa.me/6281234567890?text=Halo%20Yayasan%20Umi%20Kulsum%2C%20saya%20ingin%20melaporkan%20donasi%20saya." target="_blank"
       class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-green-700 transition-colors">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A12 12 0 003.5 20.5l-1.32 4.85a1 1 0 001.22 1.22l4.85-1.32A12 12 0 0020.52 3.48zm-8.5 17.02a10 10 0 117.07-2.93A10 10 0 0112 20.5zm5.66-7.07a1 1 0 00-1.41 0l-2.12 2.12a1 1 0 01-1.41 0l-2.12-2.12a1 1 0 00-1.41 1.41l2.12 2.12a3 3 0 004.24 0l2.12-2.12a1 1 0 000-1.41z"/></svg>
        Lapor via WhatsApp
    </a>
    <p class="mt-4 text-sm text-gray-500">Klik tombol di atas untuk langsung terhubung ke WhatsApp admin donasi kami.</p>
</section>


<!-- Call to Action -->

@endsection
