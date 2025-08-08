@extends('layouts.app')

@section('title', 'Program - Yayasan Umi Kulsum Wonosobo')

@section('content')

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[30vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Program Yayasan Umi Kulsum
Wonosobo
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Berbagai program sosial, pendidikan, kesehatan dan pemberdayaan dari Yayasan Umi Kulsum Wonosobo untuk masyarakat.
        </p>
    </div>
</section>


<!-- Program Content Section -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="mb-8 flex flex-col items-center">
    </div>
    <div class="bg-white rounded-xl border border-green-100 shadow-md p-8 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-6">1. PROGRAM SANTUNAN</h2>
        <ol class="list-decimal ml-6 text-gray-700 space-y-2 text-justify">
            <li>
                <b>Santunan Educatif</b><br>
                <span class="text-justify block">Santunan Educatif adalah Santunan dalam bidang pendidikan yang meliputi: santunan biaya sekolah, transportasi, tas sekolah, alat tulis, seragam sekolah dan sepatu.</span>
            </li>
            <li>
                <b>Santunan Produktif</b><br>
                <span class="text-justify block">Santunan Produktif adalah santunan dalam bidang usaha ekonomi yang diarahkan kepada kegiatan unit usaha Yayasan.</span>
            </li>
            <li>
                <b>Program Konsumtif</b><br>
                <span class="text-justify block">Santunan Konsumtif adalah pengabdian masyarakat dengan kegiatan pembekalan awal tahun pembelajaran, Bhakti Romadhon, Bhakti Udhiyah/Qurban, Bhakti Sosial, Yatim The Gift.</span>
            </li>
        </ol>
    </div>
    <div class="bg-white rounded-xl border border-green-100 shadow-md p-8 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-6">2. PROGRAM PENDIDIKAN NON FORMAL</h2>
        <ol class="list-decimal ml-6 text-gray-700 space-y-2 text-justify">
            <li>
                <b>Pendidikan Keterampilan, Kecakapan hidup (Life Skill) dan kursus-kursus:</b><br>
                <span class="text-justify block">Menjahit, Mengemudi, Tata Boga, Pertukangan, Perbengkelan, Peternakan, Komputer dan Bahasa.</span>
            </li>
            <li>
                <b>Pendidikan Mental dan Spiritual - Religius / Keagamaan:</b><br>
                <span class="text-justify block">Majlis Taklim, Majlis Tadarus Al-Quran dan Taman Pendidikan Al-Quran, Pendidikan Kewirausahaan / Entrepreneurship, Usaha Produktif Masyarakat, Kelompok Belajar Usaha, serta Kelompok Usaha Bersama (KUB).</span>
            </li>
        </ol>
    </div>
    <div class="bg-white rounded-xl border border-green-100 shadow-md p-8 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-6">3. PROGRAM KESEHATAN</h2>
        <p class="text-gray-700 mb-2 text-justify">Santunan Kesehatan adalah Santunan yang diarahkan kepada upaya pemeliharaan kesehatan dan pencegahan ataupun pengobatan serta diarahkan pada keikutsertaan program BPJS.</p>
    </div>
    <div class="bg-white rounded-xl border border-green-100 shadow-md p-8 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-6">4. PROGRAM WAKAF TUNAI</h2>
        <p class="text-gray-700 mb-2 text-justify">Program Wakaf Tunai adalah wakaf uang yang dikumpulkan secara kolektif dan dikelola secara produktif untuk diinvestasikan.</p>
        <ul class="list-disc ml-6 text-gray-700 space-y-1 text-justify">
            <li>Pembebasan lahan 2.000 m<sup>2</sup></li>
            <li>Pembangunan asrama yatim</li>
            <li>Pembangunan masjid</li>
        </ul>
    </div>
</section>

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
