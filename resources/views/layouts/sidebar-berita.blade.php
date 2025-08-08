{{-- Sidebar Berita Terbaru --}}
<div class="md:col-span-1">
    {{-- Header Berita Terbaru --}}
    <div class="mb-4 text-center">
        <span class="inline-block px-3 py-1 bg-red-600 text-white text-sm font-medium rounded">
            Berita Terbaru
        </span>
    </div>

    {{-- List Berita Terbaru --}}
    <div class="space-y-6">
        @foreach($berita_terkait ?? [] as $item)
        <a href="{{ route('berita.show', $item->slug) }}" class="block group">
            <div class="flex gap-4">
            @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-28 h-28 object-cover rounded">
            @else
                <div class="w-28 h-20 bg-gray-200 rounded flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            @endif
                <div class="flex-1">
                    <h4 class="text-base font-medium text-gray-900 group-hover:text-red-600 line-clamp-2 leading-snug">
                    {{ $item->judul }}
                </h4>
                <div class="text-sm text-gray-500 mt-2">
                        {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('DD/MM/YYYY') }}
                    </div>
                    <div class="text-xs text-gray-600 mt-1 line-clamp-2">
                        {{ Str::limit(strip_tags($item->deskripsi), 100) }}
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div> 