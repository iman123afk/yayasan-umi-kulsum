@extends('admin.layout.app')

@section('title', 'Dashboard Galeri')

@section('content')
<div class="container mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Galeri</h1>

    @if(session('success'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 3000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
             role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search and Add Form -->
    <div class="mb-6 p-4 bg-white rounded-lg shadow-sm border border-gray-200">
        <form action="{{ route('admin.galeri.index') }}" method="GET" class="space-y-4">
            <!-- First Row: Search Input, Search Button, Add Image Button -->
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-grow">
                        <input type="text"
                           id="search_input"
                               name="search"
                               value="{{ $search ?? '' }}"
                           class="w-full h-10 px-4 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Cari berdasarkan judul...">
                    </div>

                <!-- Search Button (separate) -->
                <button type="submit" class="h-10 w-10 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>

                <!-- Add Image Button -->
                <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center h-10 px-6 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors ml-auto flex-shrink-0">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
            Tambah Gambar
        </a>
    </div>

            <!-- Second Row: Date From, Time From, and Reset Button (if applicable) -->
            <div class="flex flex-wrap items-end gap-4">
                <!-- Date From Input -->
                <div class="flex-1 min-w-[180px] sm:max-w-[250px]">
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
                        <input type="date"
                           id="date_from"
                               name="date_from"
                               value="{{ $dateFrom ?? '' }}"
                           class="w-full h-10 px-4 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Time From Input -->
                <div class="flex-1 min-w-[150px] sm:max-w-[200px]">
                    <label for="time_from" class="block text-sm font-medium text-gray-700 mb-1">Jam Dari</label>
                        <input type="time"
                           id="time_from"
                               name="time_from"
                               value="{{ $timeFrom ?? '' }}"
                           class="w-full h-10 px-4 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Reset Button (conditional) -->
                @if($search || $dateFrom || $timeFrom)
                    <a href="{{ route('admin.galeri.index') }}" class="h-10 px-4 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel untuk desktop -->
    <div class="hidden sm:block overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                    <th scope="col" class="w-40 py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                    <th scope="col" class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th scope="col" class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th scope="col" class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Upload</th>
                    <th scope="col" class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Update</th>
                    <th scope="col" class="w-16 py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($galeri as $item)
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="py-3 px-4">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}"
                                 alt="{{ $item->title }}"
                                 class="w-20 h-20 object-cover rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 cursor-pointer"
                                 onclick="window.open(this.src, '_blank')"
                                 loading="lazy" width="80" height="80">
                        @else
                            <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center" width="80" height="80">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-900">{{ $item->title }}</td>
                    <td class="py-3 px-4 text-sm text-gray-500">{{ $item->keterangan }}</td>
                    <td class="py-3 px-4 text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($item->updated_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
                    </td>
                    <td class="py-3 px-4 text-center text-sm font-medium">
                        <div x-data="{ open: false, position: { top: 0, left: 0 } }"
                             @click.away="open = false"
                             x-init="
                                 $watch('open', value => {
                                     if (value) {
                                         const rect = $refs.button.getBoundingClientRect();
                                         position.top = rect.bottom + window.scrollY + 24; // Adjusted for more vertical space
                                         position.left = rect.right + window.scrollX - 144; // Align to the right (w-36 = 144px)
                                     }
                                 })
                             "
                             class="relative inline-block text-left">
                            <button x-ref="button" @click="open = !open" type="button" class="inline-flex justify-center items-center p-2 text-gray-400 hover:text-gray-600 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" aria-expanded="true" aria-haspopup="true">
                                <span class="sr-only">Open options</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                </svg>
                            </button>
                            <template x-teleport="body">
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50"
                                     :style="`top: ${position.top}px; left: ${position.left}px;`"
                                     role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                                    <div class="py-1" role="none">
                                        <a href="{{ Storage::url($item->image_path) }}" target="_blank" class="text-gray-700 block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem" tabindex="-1">Show</a>
                                        <a href="{{ route('admin.galeri.edit', $item->id) }}" class="text-gray-700 block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem" tabindex="-1">Edit</a>
                                        <button type="button"
                                       data-modal-target="deleteModal{{ $item->id }}"
                                       data-modal-toggle="deleteModal{{ $item->id }}"
                                                class="text-red-700 block w-full text-left px-4 py-2 text-sm hover:bg-gray-100" role="menuitem" tabindex="-1">
                                        Delete
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <x-modal-delete
                            id="deleteModal{{ $item->id }}"
                            action="{{ route('admin.galeri.destroy', $item->id) }}"
                        />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-500">
                        Belum ada data galeri.
                </td>
            </tr>
                @endforelse
        </tbody>
    </table>
    </div>

    <!-- Tampilan kartu untuk mobile -->
    <div class="sm:hidden space-y-4">
        @forelse($galeri as $item)
        <div class="bg-white rounded-xl shadow p-4 border border-gray-200 flex flex-col">
            <div class="flex items-start space-x-4 mb-4">
                <div class="flex-shrink-0">
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}"
                             alt="{{ $item->title }}"
                             class="w-20 h-20 object-cover rounded-lg shadow-sm cursor-pointer"
                             onclick="window.open(this.src, '_blank')"
                             loading="lazy" width="80" height="80">
                    @else
                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center" width="80" height="80">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-lg font-semibold text-gray-900 mb-1">{{ $item->title }}</p>
                    @if($item->keterangan)
                        <p class="text-sm text-gray-600 mb-1">{{ $item->keterangan }}</p>
                    @endif
                    <p class="text-sm text-gray-600">Upload: {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</p>
                    <p class="text-sm text-gray-600">Update: {{ \Carbon\Carbon::parse($item->updated_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }}</p>
                </div>
            </div>
            <div class="flex justify-end mt-auto space-x-3">
                <a href="{{ Storage::url($item->image_path) }}" target="_blank" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-300 transition">Show</a>
                <a href="{{ route('admin.galeri.edit', $item->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-md text-sm font-medium hover:bg-yellow-600 transition">Edit</a>
                <button type="button" data-modal-target="deleteModal{{ $item->id }}" data-modal-toggle="deleteModal{{ $item->id }}" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
        <x-modal-delete
            id="deleteModal{{ $item->id }}"
            action="{{ route('admin.galeri.destroy', $item->id) }}"
        />
        @empty
        <div class="text-center py-8 bg-white rounded-xl shadow border border-gray-200">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" width="48" height="48">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data galeri</h3>
            <p class="mt-1 text-sm text-gray-500">Gambar galeri akan muncul di sini.</p>
        </div>
        @endforelse
    </div>

    @if($galeri->hasPages())
        <div class="mt-6">
        {{ $galeri->links() }}
        </div>
    @endif
</div>
@endsection