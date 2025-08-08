@extends('admin.layout.app')

@section('title', '')

@section('content')
<div class="bg-white w-full px-4 py-4 border-b flex items-center gap-2">
    <a href="{{ route('admin.berita.index') }}" class="text-gray-600 hover:text-gray-900">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-xl font-medium">Tambah Berita</h1>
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
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                    <input type="text"
                           name="judul"
                           id="judul"
                           value="{{ old('judul') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan judul berita"
                           required>
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                    <div class="mt-1 flex flex-col gap-4">
                        <div class="flex items-center justify-center w-full">
                            <label form="gambar" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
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
                                       class="hidden"
                                   required>
                            </label>
                        </div>
                        @error('gambar')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden">
                            <textarea
                            name="deskripsi"
                            id="deskripsi"
                            class="tinymce-editor w-full px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                                rows="15"
                                placeholder="Masukkan deskripsi berita"
                            required
                        >{{ old('deskripsi') }}</textarea>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        Gunakan editor untuk memformat teks, menambahkan gambar, tabel, dan konten lainnya.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-4">
                <a href="{{ route('admin.berita.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Berita
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
console.log('Scripts section reached.');
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.9.0/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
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

    console.log('DOMContentLoaded event fired.');
    console.log('Attempting to initialize TinyMCE.');
    var deskripsiTextarea = document.getElementById('deskripsi');
    if (deskripsiTextarea) {
        console.log('Found #deskripsi textarea. Initializing TinyMCE.');
        tinymce.init({
            selector: '#deskripsi',
            plugins: 'advlist autolink lists link image charmap print preview anchor formatpainter forecolor backcolor fontselect fontsizeselect strikethrough subscript superscript visualblocks lineheight table hr',
            toolbar: 'lineheight, undo redo | fontselect fontsizeselect | forecolor backcolor | bold italic underline strikethrough subscript superscript | formatpainter | alignleft aligncenter alignright alignjustify | formatselect | bullist numlist | indent outdent | link image table hr',
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            }
        });
    } else {
        console.error('Textarea with ID #deskripsi not found.');
    }
});
</script>
@endpush
