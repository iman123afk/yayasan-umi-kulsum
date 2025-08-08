@extends('layouts.app')

@section('title', 'Kontak - Yayasan Umi Kulsum Wonosobo')

@section('content')


<!-- Hero Section -->
<section class="relative flex flex-col items-center justify-center text-center min-h-[40vh] py-12 bg-white overflow-hidden mb-12">
    <div class="absolute left-0 top-0 w-40 h-40 bg-green-100 rounded-full opacity-20 blur-2xl -z-1"></div>
    <div class="absolute right-0 bottom-0 w-56 h-56 bg-green-50 rounded-full opacity-10 blur-2xl -z-1"></div>
    <div class="relative z-10 max-w-xl mx-auto">
        <h1 class="mb-4 text-3xl md:text-5xl font-extrabold tracking-tight leading-tight text-green-700 drop-shadow-lg">
            Hubungi Kami
        </h1>
        <p class="mb-8 text-lg md:text-xl text-gray-700 font-medium">
            Silakan hubungi kami untuk informasi lebih lanjut tentang program dan kegiatan Yayasan Umi Kulsum Wonosobo
        </p>
    </div>
</section>


<!-- Kontak Section -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- Informasi Kontak Card -->
        <div class="flex h-full">
            <div class="bg-white rounded-2xl border border-green-200 shadow-lg p-8 flex flex-col justify-between h-full">
                <h2 class="text-2xl font-bold text-green-700 mb-6 flex items-center gap-2">
                    <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 01.88 7.903A5.5 5.5 0 1112 6.5c.338 0 .67.03.995.086"/></svg>
                    Informasi Kontak
                </h2>
                @php
                    $kontak = \App\Models\Kontak::first();
                    $alamat = $kontak->alamat ?? '-';
                    $tels = isset($kontak->telepon) ? (is_array($kontak->telepon) ? $kontak->telepon : json_decode($kontak->telepon, true)) : [];
                    $was = isset($kontak->wa) ? (is_array($kontak->wa) ? $kontak->wa : json_decode($kontak->wa, true)) : [];
                    $emails = isset($kontak->email) ? (is_array($kontak->email) ? $kontak->email : json_decode($kontak->email, true)) : [];
                @endphp
                <div class="space-y-6">
                    <!-- Alamat -->
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Alamat</h3>
                            <p class="mt-1 text-gray-600">{{ $alamat }}</p>
                        </div>
                    </div>
                    <!-- Telepon -->
                    @if(!empty($tels))
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Telepon</h3>
                            <div class="mt-1 space-y-1">
                                @foreach($tels as $tel)
                                    @if($tel)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $tel) }}"
                                           class="block text-green-600 hover:text-green-700 font-medium transition-colors">
                                            {{ $tel }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- WhatsApp -->
                    @if(!empty($was))
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">WhatsApp</h3>
                            <div class="mt-1 space-y-1">
                                @foreach($was as $wa)
                                    @if($wa)
                                        <a href="https://wa.me/{{ ltrim(preg_replace('/[^0-9]/', '', $wa), '0') ? '62' . ltrim(preg_replace('/[^0-9]/', '', $wa), '0') : '' }}"
                                           target="_blank"
                                           class="block text-green-600 hover:text-green-700 font-medium transition-colors">
                                            {{ $wa }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- Email -->
                    @if(!empty($emails))
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                            <div class="mt-1 space-y-1">
                                @foreach($emails as $email)
                                    @if($email)
                                        <a href="mailto:{{ $email }}?subject=Hubungi Yayasan Umi Kulsum Wonosobo"
                                           class="block text-green-600 hover:text-green-700 font-medium transition-colors">
                                            {{ $email }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- Jam Layanan -->
                    @if(!empty($kontak->jam_layanan))
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Jam Layanan</h3>
                            <p class="mt-1 text-gray-600">{{ $kontak->jam_layanan }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- Google Maps Card -->
        <div class="flex h-full">
            <div class="bg-white rounded-2xl border border-green-200 shadow-lg p-8 flex flex-col justify-between h-full">
                <h2 class="text-2xl font-bold text-green-700 mb-6 flex items-center gap-2">
                    <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A2 2 0 013 15.382V5a2 2 0 012-2h14a2 2 0 012 2v10.382a2 2 0 01-1.553 1.894L15 20"/></svg>
                    Lokasi Kami
                </h2>
                <div class="aspect-w-16 aspect-h-9 mb-2">
                    @if(!empty($kontak->maps_url))
                        <iframe src="{{ $kontak->maps_url }}"
                                class="w-full h-72 rounded-lg border border-green-100"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @else
                        <iframe src="https://www.google.com/maps?q={{ urlencode($alamat) }}&output=embed"
                                class="w-full h-72 rounded-lg border border-green-100"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Call to Action Section -->

@endsection
