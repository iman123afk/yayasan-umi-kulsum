@extends('admin.layout.app')

@section('title', 'Edit Berita')

@section('content')
<div class="bg-white w-full px-4 py-4 border-b flex items-center gap-2">
    <a href="{{ route('admin.berita.index') }}" class="text-gray-600 hover:text-gray-900">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-xl font-medium">Edit Berita</h1>
        </div>

<div class="p-10 bg-gray-50">
        @if($errors->any())
    <div class="mb-6">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        </div>
        @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                    <input type="text"
                           name="judul"
                           id="judul"
                           value="{{ old('judul', $berita->judul) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan judul berita"
                           required>
            </div>

                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                    <div class="mt-1 flex flex-col gap-4">
                @if($berita->gambar)
                        <div class="w-full max-h-64 overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-auto">
                        </div>
                        @endif
                        <div class="flex items-center justify-center w-full">
                            <label for="gambar" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <div id="imagePreview" class="hidden w-full h-full">
                                    <img src="" alt="Preview" class="w-full h-full object-contain">
                                </div>
                                <div id="uploadIcon" class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                    <p class="text-xs text-gray-500">PNG, JPG, JPEG atau GIF (MAX. 5MB)</p>
                                </div>
                                <input type="file"
                                       name="gambar"
                                       id="gambar"
                                       accept="image/*"
                                       class="hidden">
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="konten" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden">
                        <!-- Editor -->
                        <div class="relative">
                            <textarea
                                name="deskripsi"
                                id="deskripsi"
                                rows="15"
                                class="w-full px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan deskripsi berita"
                          required>{{ old('deskripsi', $berita->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-4">
                <a href="{{ route('admin.berita.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.9.0/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview code
    const gambarInput = document.getElementById('gambar');
    const imagePreview = document.getElementById('imagePreview');
    const uploadIcon = document.getElementById('uploadIcon');
    const previewImg = imagePreview.querySelector('img');

    gambarInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.classList.remove('hidden');
                uploadIcon.classList.add('hidden');
            }

            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Drag and drop functionality
    const dropZone = document.querySelector('label[for="gambar"]');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    });

    function highlight(e) {
        dropZone.classList.add('border-blue-500', 'bg-blue-50');
    }

    function unhighlight(e) {
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    }

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        gambarInput.files = files;

        if (files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.classList.remove('hidden');
                uploadIcon.classList.add('hidden');
            }

            reader.readAsDataURL(files[0]);
        }
    }

    // TinyMCE initialization
    tinymce.init({
        selector: '#deskripsi',
        plugins: 'advlist autolink lists link image charmap print preview anchor formatpainter forecolor backcolor fontselect fontsizeselect strikethrough subscript superscript visualblocks lineheight table hr',
        toolbar: 'lineheight, undo redo | fontselect fontsizeselect | forecolor backcolor | bold italic underline strikethrough subscript superscript | formatpainter | alignleft aligncenter alignright alignjustify | formatselect | bullist numlist | indent outdent | link image table hr',
    });
});
</script>
@endpush

@endsection
