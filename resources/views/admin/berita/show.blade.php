@extends('admin.layout.app')

@section('title', 'Detail Berita')

@section('content')
<div class="py-6 px-2 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto w-full">
        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-3">
            <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <a href="{{ route('admin.berita.edit', $berita->slug) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
</div>

        <!-- Gambar Utama -->
        @if($berita->gambar)
        <div class="mb-8 rounded-2xl overflow-hidden bg-white shadow border border-gray-200 group transition-all">
            <div class="aspect-w-16 aspect-h-9 bg-gray-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="object-contain max-h-96 w-auto mx-auto transition-transform duration-300 group-hover:scale-105">
                </div>
        </div>
        @endif

        <!-- Card Konten -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <!-- Judul & Meta -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-3 leading-tight">{{ $berita->judul }}</h1>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm mb-6">
                <div class="flex items-center text-gray-500">
                    <svg class="w-4 h-4 mr-1.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Dibuat: {{ \Carbon\Carbon::parse($berita->created_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</span>
                </div>
                <div class="flex items-center text-gray-500">
                    <svg class="w-4 h-4 mr-1.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Diperbarui: {{ \Carbon\Carbon::parse($berita->updated_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</span>
                </div>
            </div>

            <!-- Isi Berita -->
            <div class="prose prose-blue max-w-none text-gray-800 leading-relaxed text-base sm:text-lg mb-8">
                {!! $berita->deskripsi !!}
            </div>

            <!-- Slug/SEO -->
            <div class="pt-6 border-t border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Slug/URL Berita</h3>
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                    <div class="flex-1 text-sm text-gray-700 font-mono bg-gray-50 px-4 py-2 rounded-lg border border-gray-200 truncate break-all">
                        {{ $berita->slug }}
                    </div>
                    <button onclick="copyToClipboard('{{ $berita->slug }}')" class="p-2 text-gray-500 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-colors flex-shrink-0 flex items-center" title="Salin Slug">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        <span class="ml-2 hidden sm:inline">Salin</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg shadow-xl z-50 text-sm opacity-0 transition-opacity duration-300 transform translate-y-2';
        toast.textContent = 'Slug berhasil disalin!';
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('opacity-100', 'translate-y-0'), 10);
        setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }).catch(err => {
        console.error('Failed to copy text: ', err);
    });
}
</script>
@endpush

@push('styles')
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