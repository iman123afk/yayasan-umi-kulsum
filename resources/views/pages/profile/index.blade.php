@extends('layouts.app')

@section('title', 'Profil - Yayasan Umi Kulsum Wonosobo')

@section('content')

<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[40vh] py-20 bg-white overflow-hidden">
    <div class="absolute left-0 top-0 w-64 h-64 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-80 h-80 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-2xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Profil Yayasan Umi Kulsum Wonosobo
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Membangun Generasi Unggul dan Berakhlak Mulia
        </p>
    </div>
</section>



<!-- Deskripsi Section -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="bg-white rounded-2xl border border-green-100 shadow-lg p-10 flex flex-col md:flex-row gap-10 items-center">
        <div class="flex-1">
            <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-6">Tentang Yayasan Umi Kulsum Wonosobo</h2>
            <p class="text-base md:text-lg text-gray-700 mb-4 text-justify">
Yayasan Umi Kulsum Wonosobo (YUKWON) berdiri pada tahun 2018 di Kertek, Wonosobo, berangkat dari kepedulian terhadap anak yatim, piatu, dan dhuafa. Sejak awal, yayasan ini berfokus pada pembinaan, pemberdayaan, serta peningkatan akses pendidikan dan kesejahteraan bagi masyarakat kurang mampu.
            </p>
            <p class="text-base md:text-lg text-gray-700 text-justify">
Pada tahun 2020, YUKWON resmi berbadan hukum dengan berbagai legalitas dan akreditasi dari pemerintah. Berbagai program unggulan telah dijalankan, seperti santunan pendidikan, pelatihan keterampilan, layanan sosial, dan pengembangan usaha produktif untuk mendukung kemandirian penerima manfaat.
            </p>
</div>
        <div class="flex-1 flex justify-center">
            <img src="{{ asset('img/Logoyayasan.png') }}" alt="Yayasan Umi Kulsum Wonosobo">
        </div>
    </div>
</section>






<!-- Visi & Misi Section -->
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="bg-green-50 rounded-2xl border border-green-100 shadow-lg p-10">
        <div class="mb-8 text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-3">Visi &amp; Misi</h2>
        </div>
        <div class="flex flex-col gap-8 items-center">
            <div class="w-full">
                <h3 class="text-xl font-bold text-green-700 mb-4 text-center">Visi</h3>
                <p class="text-gray-700 mb-4 text-center">Membangun Generasi Yang Cerdas Berahlaqul Karimah Dalam Kemandirian dan Kesehjateraan.</p>
            </div>
            <div class="w-full">
                <h3 class="text-xl font-bold text-green-700 mb-4 text-center">Misi</h3>
                <ol class="space-y-2 list-decimal mx-auto text-left" style="max-width: 600px;">
                    <li>Menyelengarakan kegiatan pembinaan mental spiritual civitas Yayasan dan masyarakat.</li>
                    <li>Menyelengarakan pembinaan keluarga sakinah.</li>
                    <li>Mengadakan kegiatan usaha dan pelayanan sosial.</li>
                    <li>Membangun dan mengelola sarana ibadah, kesehatan masyarakat.</li>
                    <li>Mencari, menggali dan mengelola sumber-sumber pendanaan yang sah dan halal dengan mengefektifkan dan memprioritaskan penggunaanya untuk peningkatan kualitas kehidupan yatim, piatu dan masyarakat kurang mampu.</li>
                </ol>
            </div>
        </div>
    </div>
</section>


<!-- Program Unggulan Section (disamakan dengan donasi) -->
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
    </div>

</div>
</section>


<!-- Legalitas & Akreditasi Section -->
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
    <div class="bg-white rounded-2xl border-l-8 border-green-500 shadow-lg p-8 flex flex-col md:flex-row gap-8 items-start">
        <div class="flex-1">
            <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-4 flex items-center gap-2">
                Legalitas & Akreditasi
            </h2>
            <p class="text-gray-700 mb-4 text-justify">
                <span class="font-semibold text-green-700">Yayasan Umi Kulsum Wonosobo (YUKWON)</span> bergerak dalam bidang pembinaan dan pemberdayaan masyarakat, khususnya anak yatim, piatu, dan dhuafa di daerah Kertek, Wonosobo. Terdaftar resmi:
            </p>
            <ul class="list-disc ml-6 text-gray-700 space-y-1">
                <li><b>Akte Notaris No. 01</b> (03 Agustus 2020)</li>
                <li><b>SK Menkumham No. AHU.0012796.AM.01.04.2020</b></li>
                <li><b>SIOP Dinsos No. 460/084/2020</b></li>
                <li><b>NPWP 95.550.944.3 533.000</b> (4 Agustus 2020)</li>
                <li><b>Akreditasi Mensos RI B</b> (0658.SA LKS.B/2021)</li>
            </ul>
        </div>
    </div>
</section>


<div class="h-10"></div>



@endsection
