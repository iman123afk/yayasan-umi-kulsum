@extends('admin.layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-gray-600">Ringkasan aktivitas dan statistik website</p>
    </div>

    <!-- Statistik Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Total Berita Card -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Berita</p>
                        <h3 class="text-3xl font-bold text-gray-900">{{ $totalBerita ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <img src="{{ asset('img/placeholder_news.svg') }}" alt="News Icon" class="w-8 h-8" loading="lazy" width="32" height="32">
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="flex items-center text-emerald-600 mr-2">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            Aktif
                        </span>
                        <span>Diperbarui hari ini</span>
                    </div>
                </div>
        </div>

        <!-- Total Galeri Card -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Galeri</p>
                        <h3 class="text-3xl font-bold text-gray-900">{{ $totalGaleri ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <img src="{{ asset('img/placeholder_gallery.svg') }}" alt="Gallery Icon" class="w-8 h-8" loading="lazy" width="32" height="32">
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="flex items-center text-emerald-600 mr-2">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            Aktif
                        </span>
                        <span>Diperbarui hari ini</span>
                    </div>
                </div>
        </div>
    </div>

    <!-- Grafik Statistik -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Statistik Berita</h2>
                    <p class="text-sm text-gray-600">Perkembangan jumlah berita yang dipublikasikan</p>
                </div>
                <div class="inline-flex bg-gray-100 rounded-lg p-1">
                    <button class="px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 focus:outline-none text-gray-600 hover:bg-gray-200" data-filter="day">Hari</button>
                    <button class="px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 focus:outline-none text-gray-600 hover:bg-gray-200" data-filter="month">Bulan</button>
                    <button class="px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 focus:outline-none text-gray-600 hover:bg-gray-200" data-filter="year">Tahun</button>
                </div>
            </div>
            <div class="relative h-[350px]">
                <canvas id="statistikChart" width="800" height="350"></canvas>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Aktivitas Terbaru</h2>
                    <p class="text-sm text-gray-600">Ringkasan aktivitas terbaru website</p>
                </div>
            </div>
            <div class="space-y-4">
                @forelse($activities as $activity)
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center mr-4 bg-blue-100">
                            @if($activity->type == 'berita')
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $activity->description }}</p>
                            <div class="flex items-center mt-1">
                                @if($activity->user)
                                    <span class="text-sm text-gray-600">oleh {{ $activity->user->name }}</span>
                                    <span class="mx-2 text-gray-400">&bull;</span>
                                @endif
                                <span class="text-sm text-gray-600">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            @php
                                $actionClasses = '';
                                switch($activity->action) {
                                    case 'create':
                                        $actionClasses = 'bg-green-100 text-green-800';
                                        break;
                                    case 'update':
                                        $actionClasses = 'bg-blue-100 text-blue-800';
                                        break;
                                    default:
                                        $actionClasses = 'bg-red-100 text-red-800';
                                        break;
                                }
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $actionClasses }}">
                                @switch($activity->action)
                                    @case('create')
                                        Ditambahkan
                                        @break
                                    @case('update')
                                        Diperbarui
                                        @break
                                    @default
                                        Dihapus
                                @endswitch
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada aktivitas</h3>
                        <p class="mt-1 text-sm text-gray-500">Aktivitas akan muncul saat ada perubahan pada berita atau galeri.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="application/json" id="statistikData">
{
    "harian": {!! json_encode($statistikHarian ?? []) !!},
    "bulanan": {!! json_encode($statistikBulanan ?? []) !!},
    "tahunan": {!! json_encode($statistikTahunan ?? []) !!}
        }
</script>
@vite(['resources/js/admin_dashboard.js'])
@endpush

@endsection 