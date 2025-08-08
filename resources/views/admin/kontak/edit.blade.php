@extends('admin.layout.app')
@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white rounded-xl shadow p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Kontak</h2>
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <form action="{{ route('admin.kontak.update') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block font-semibold mb-1">Alamat</label>
            <input type="text" name="alamat" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400" value="{{ old('alamat', $kontak->alamat ?? '') }}">
        </div>
        <div>
            <label class="block font-semibold mb-1">Telepon</label>
            <div id="telepon-wrapper">
                @php
                    $telepons = old('telepon', isset($kontak->telepon) ? (is_array($kontak->telepon) ? $kontak->telepon : [$kontak->telepon]) : ['']);
                @endphp
                @foreach($telepons as $i => $tel)
                <div class="flex mb-2 telepon-item">
                    <input type="text" name="telepon[]" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400" value="{{ $tel }}" placeholder="+6281234567890">
                    <button type="button" class="ml-2 px-3 py-2 bg-red-500 text-white rounded remove-telepon" style="display: {{ $i == 0 ? 'none' : 'inline-block' }};">Hapus</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-telepon" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded">Tambah Telepon</button>
        </div>
        <div>
            <label class="block font-semibold mb-1">WA</label>
            <div id="wa-wrapper">
                @php
                    $was = old('wa', isset($kontak->wa) ? (is_array($kontak->wa) ? $kontak->wa : [$kontak->wa]) : ['']);
                @endphp
                @foreach($was as $i => $wa)
                <div class="flex mb-2 wa-item">
                    <input type="text" name="wa[]" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400" value="{{ $wa }}" placeholder="08xxxxxxxxxx">
                    <button type="button" class="ml-2 px-3 py-2 bg-red-500 text-white rounded remove-wa" style="display: {{ $i == 0 ? 'none' : 'inline-block' }};">Hapus</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-wa" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded">Tambah WA</button>
        </div>
        <div>
            <label class="block font-semibold mb-1">Email</label>
            <div id="email-wrapper">
                @php
                    $emails = old('email', isset($kontak->email) ? (is_array($kontak->email) ? $kontak->email : [$kontak->email]) : ['']);
                @endphp
                @foreach($emails as $i => $email)
                <div class="flex mb-2 email-item">
                    <input type="text" name="email[]" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400" value="{{ $email }}" placeholder="email@example.com">
                    <button type="button" class="ml-2 px-3 py-2 bg-red-500 text-white rounded remove-email" style="display: {{ $i == 0 ? 'none' : 'inline-block' }};">Hapus</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-email" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded">Tambah Email</button>
        </div>
        <div>
            <label class="block font-semibold mb-1">Jam Layanan</label>
            <textarea name="jam_layanan" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none" placeholder="Contoh:\nSenin - Sabtu: 09.00 - 16.00\nHari Libur: Tutup">{{ old('jam_layanan', $kontak->jam_layanan ?? '') }}</textarea>
        </div>
        <div>
            <label class="block font-semibold mb-1">Link Google Maps (untuk peta di footer, masukkan link embed dari src iframe, contoh: https://www.google.com/maps/embed?pb=...)</label>
            <input type="text" name="maps_url" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400" value="{{ old('maps_url', $kontak->maps_url ?? '') }}" placeholder="https://www.google.com/maps/embed?pb=...">
            <p class="text-xs text-gray-500 mt-1">Ambil link dari <b>src</b> pada kode embed iframe Google Maps.</p>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">Simpan</button>
            <a href="{{ route('admin.kontak.index') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Telepon
    const wrapper = document.getElementById('telepon-wrapper');
    const addBtn = document.getElementById('add-telepon');
    addBtn.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'flex mb-2 telepon-item';
        div.innerHTML = `<input type=\"text\" name=\"telepon[]\" class=\"w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400\" placeholder=\"+6281234567890\"> <button type=\"button\" class=\"ml-2 px-3 py-2 bg-red-500 text-white rounded remove-telepon\">Hapus</button>`;
        wrapper.appendChild(div);
    });
    wrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-telepon')) {
            e.target.parentElement.remove();
        }
    });
    // WA
    const waWrapper = document.getElementById('wa-wrapper');
    const addWaBtn = document.getElementById('add-wa');
    addWaBtn.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'flex mb-2 wa-item';
        div.innerHTML = `<input type=\"text\" name=\"wa[]\" class=\"w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400\" placeholder=\"08xxxxxxxxxx\"> <button type=\"button\" class=\"ml-2 px-3 py-2 bg-red-500 text-white rounded remove-wa\">Hapus</button>`;
        waWrapper.appendChild(div);
    });
    waWrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-wa')) {
            e.target.parentElement.remove();
        }
    });
    // Email
    const emailWrapper = document.getElementById('email-wrapper');
    const addEmailBtn = document.getElementById('add-email');
    addEmailBtn.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'flex mb-2 email-item';
        div.innerHTML = `<input type=\"text\" name=\"email[]\" class=\"w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400\" placeholder=\"email@example.com\"> <button type=\"button\" class=\"ml-2 px-3 py-2 bg-red-500 text-white rounded remove-email\">Hapus</button>`;
        emailWrapper.appendChild(div);
    });
    emailWrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-email')) {
            e.target.parentElement.remove();
        }
    });
});
</script>
@endpush 