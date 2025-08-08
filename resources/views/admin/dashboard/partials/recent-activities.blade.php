<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h2>
        
        @if($activities->count() > 0)
            <div class="space-y-4">
                @foreach($activities as $activity)
                    <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg">
                        <!-- Icon berdasarkan tipe aktivitas -->
                        <div class="flex-shrink-0">
                            @if($activity->type == 'berita')
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2"></path>
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                        
                        <!-- Informasi aktivitas -->
                        <div class="flex-1">
                            <p class="text-gray-800">{{ $activity->description }}</p>
                            <div class="mt-1 flex items-center text-sm text-gray-500">
                                <!-- User info jika tersedia -->
                                @if($activity->user)
                                    <span>oleh {{ $activity->user->name }}</span>
                                    <span class="mx-2">&bull;</span>
                                @endif
                                <!-- Waktu aktivitas -->
                                <span>{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <!-- Badge status -->
                        <div class="flex-shrink-0">
                            @switch($activity->action)
                                @case('create')
                                    <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Ditambahkan</span>
                                    @break
                                @case('update')
                                    <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">Diperbarui</span>
                                    @break
                                @case('delete')
                                    <span class="px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">Dihapus</span>
                                    @break
                            @endswitch
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 text-gray-500">
                Belum ada aktivitas
            </div>
        @endif
    </div>
</div> 