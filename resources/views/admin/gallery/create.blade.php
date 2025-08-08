@extends('admin.layout.app')

@section('title', '')

@section('content')
<div class="bg-white w-full px-4 py-4 border-b flex items-center gap-2">
    <a href="{{ route('admin.galeri.index') }}" class="text-gray-600 hover:text-gray-900">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-xl font-medium">Tambah Galeri</h1>
</div>

<div class="py-10 bg-gray-50 min-h-screen">
    @if($errors->any())
    <div class="mb-6 max-w-2xl mx-auto">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 max-w-2xl mx-auto p-8">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                    <input type="text"
                           name="title"
                   id="title"
                   value="{{ old('title') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan judul galeri"
                           required>
                </div>
                <div>
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan"
                              id="keterangan"
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Masukkan keterangan galeri (opsional)">{{ old('keterangan') }}</textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                    <div class="mt-1 flex flex-col gap-4">
                        <div class="flex items-center justify-center w-full">
                            <label for="image" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 relative">
                                <div id="imagePreview" class="hidden absolute inset-0 flex items-center justify-center bg-white bg-opacity-80 z-10 rounded-lg">
                                    <img src="" alt="Preview" class="max-h-40 max-w-full object-contain rounded-lg">
                                </div>
                                <div id="uploadIcon" class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                    <p class="text-xs text-gray-500">PNG, JPG, JPEG atau GIF (MAX. 5MB)</p>
        </div>
                                <input type="file"
                                       name="image"
                                       id="image"
                                       accept="image/*"
                                       class="hidden"
                                       required>
                </label>
            </div>
            @error('image')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-4">
            <a href="{{ route('admin.galeri.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Batal
            </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Galeri
                </button>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const uploadIcon = document.getElementById('uploadIcon');
    const previewImg = imagePreview.querySelector('img');

    imageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.classList.remove('hidden');
                uploadIcon.classList.add('hidden');
            }
            reader.readAsDataURL(e.target.files[0]);
        } else {
            imagePreview.classList.add('hidden');
            uploadIcon.classList.remove('hidden');
        }
    });
});
</script>
@endpush
