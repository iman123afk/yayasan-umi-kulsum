@extends('layouts.app')

@section('title', 'Halaman Kadaluarsa')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="max-w-xl w-full bg-white shadow-lg rounded-lg p-8 text-center">
        <div class="mb-4">
            <h1 class="text-6xl font-bold text-red-600">419</h1>
            <h2 class="text-2xl font-semibold text-gray-800 mt-4">Halaman Kadaluarsa</h2>
        </div>
        <p class="text-gray-600 mb-8">
            Maaf, sesi Anda telah berakhir. Silakan muat ulang halaman dan coba lagi.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ url()->previous() }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                Kembali
            </a>
            <a href="{{ url('/') }}" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">
                Beranda
            </a>
        </div>
    </div>
</div>
@endsection 