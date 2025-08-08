@extends('admin.layout.app')
@section('title', 'Dashboard Kontak')
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Kontak</h2>
        <a href="{{ route('admin.kontak.edit') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">Edit Kontak</a>
    </div>
    @if($kontak)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start">
                <div class="mb-2 text-red-500">@svg('heroicon-o-map-pin', 'w-6 h-6 inline') <span class="font-semibold">Alamat</span></div>
                <div class="text-gray-700">{{ $kontak->alamat }}</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start">
                <div class="mb-2 text-blue-500">@svg('heroicon-o-map-pin', 'w-6 h-6 inline') <span class="font-semibold">Lokasi</span></div>
                <div class="text-gray-700">
                    <a href="https://www.google.com/maps/search/{{ urlencode($kontak->alamat ?? '-') }}" target="_blank" class="text-blue-600 hover:underline">View Google Maps</a>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start">
                <div class="mb-2 text-blue-500">@svg('heroicon-o-phone', 'w-6 h-6 inline') <span class="font-semibold">Telepon</span></div>
                <div class="text-gray-700">
                    @php $tels = is_array($kontak->telepon) ? $kontak->telepon : json_decode($kontak->telepon, true); @endphp
                    @if(is_array($tels))
                        @foreach($tels as $tel)
                            @if($tel)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $tel) }}" class="text-blue-600 hover:underline d-block">{{ $tel }}</a><br>
                            @endif
                        @endforeach
                    @else
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak->telepon ?? '-') }}" class="text-blue-600 hover:underline">{{ $kontak->telepon ?? '-' }}</a>
                    @endif
                </div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start">
                <div class="mb-2 text-green-600">@svg('heroicon-o-envelope', 'w-6 h-6 inline') <span class="font-semibold">Email</span></div>
                <div class="text-gray-700">
                    @php $emails = is_array($kontak->email) ? $kontak->email : json_decode($kontak->email, true); @endphp
                    @if(is_array($emails))
                        @foreach($emails as $email)
                            @if($email)
                                <a href="mailto:{{ $email }}" class="text-blue-600 hover:underline d-block">{{ $email }}</a><br>
                            @endif
                        @endforeach
                    @else
                        <a href="mailto:{{ $kontak->email ?? '-' }}" class="text-blue-600 hover:underline">{{ $kontak->email ?? '-' }}</a>
                    @endif
                </div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start">
                <div class="mb-2 text-yellow-500">@svg('heroicon-o-clock', 'w-6 h-6 inline') <span class="font-semibold">Jam Layanan</span></div>
                <div class="text-gray-700">{{ $kontak->jam_layanan }}</div>
            </div>
        </div>
    @else
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow mt-8" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/></svg>
                <span class="font-semibold">Data kontak belum diisi.</span> <a href="{{ route('admin.kontak.edit') }}" class="ml-2 underline text-yellow-800">Isi sekarang</a>
            </div>
        </div>
    @endif
@endsection
