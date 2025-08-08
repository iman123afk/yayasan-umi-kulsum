<form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
            Judul
        </label>
        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
               id="title" 
               type="text" 
               name="title" 
               value="{{ old('title', $galeri->title) }}"
               placeholder="Masukkan judul">
        @error('title')
            <p class="text-red-500 text-xs italic">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2" for="keterangan">
            Keterangan
        </label>
        <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                  id="keterangan" 
                  name="keterangan" 
                  rows="3"
                  placeholder="Masukkan keterangan galeri (opsional)">{{ old('keterangan', $galeri->keterangan) }}</textarea>
        @error('keterangan')
            <p class="text-red-500 text-xs italic">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4" x-data="imageViewer('{{ asset('storage/' . $galeri->image_path) }}')">
        <!-- Preview Image -->
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Preview
            </label>
            <img :src="imageUrl" 
                 class="w-48 h-48 object-cover rounded-lg shadow-sm"
                 alt="Preview">
        </div>

        <label class="block text-gray-700 text-sm font-bold mb-2" for="image">
            Ganti Gambar (Opsional)
        </label>
        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
               id="image" 
               type="file" 
               name="image"
               @change="fileChosen">
        @error('image')
            <p class="text-red-500 text-xs italic">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between">
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" 
                type="submit">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.galeri.index') }}" 
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Batal
        </a>
    </div>
</form> 