@extends('admin.layout.app')

@section('title', 'Manajemen User')

@section('content')
<div class="py-6 px-2 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-3">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Manajemen User</h2>
                <p class="mt-1 text-sm text-gray-500">Kelola semua akun pengguna yang terdaftar di sistem.</p>
            </div>
            <a href="{{ route('admin.usermanagement.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah User
            </a>
</div>

        {{-- Session Success --}}
@if(session('success'))
        <div id="success-alert" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm" role="alert">
            <div class="flex">
                <div class="py-1"><svg class="w-6 h-6 mr-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg></div>
                <div>
                    <p class="font-bold">Sukses!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- User List --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="divide-y divide-gray-200">
                @forelse($users as $user)
                <div class="p-4 hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex flex-wrap items-center justify-between gap-y-4 gap-x-6 sm:grid sm:grid-cols-12 sm:gap-4">
                        
                        {{-- Info: Avatar, Name, Email --}}
                        <div class="flex items-center gap-4 sm:col-span-5">
                            <img class="h-11 w-11 rounded-full object-cover shrink-0" src="{{ $user->photo ? asset('storage/' . $user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random&color=fff' }}" alt="{{ $user->name }}">
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                                <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>
                            </div>
                        </div>

                        {{-- Role --}}
                        <div class="sm:col-span-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                {{ $user->role == 'super_admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                <span class="h-2 w-2 mr-2 rounded-full {{ $user->role == 'super_admin' ? 'bg-red-500' : 'bg-blue-500' }}"></span>
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </div>
                        
                        {{-- Actions --}}
                        <div class="flex items-center gap-2 sm:col-span-3 sm:justify-end">
                            <a href="{{ route('admin.usermanagement.edit', $user->id) }}" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit User">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            @if(Auth::id() !== $user->id)
                            <form action="{{ route('admin.usermanagement.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus User">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
@endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 px-6">
                    <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197m0 0A5.975 5.975 0 0112 13a5.975 5.975 0 013 5.197M4 19a4 4 0 110-8 4 4 0 010 8z"></path></svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada user ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan user baru.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection 

@push('scripts')
<script>
    // Auto-hide success alert
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s ease';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }, 3000);
    }
</script>
@endpush 