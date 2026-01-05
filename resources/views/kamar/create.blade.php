@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="mb-6 flex justify-between items-center">
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Tambah Kamar Baru</h1>
        <p class="text-sm text-gray-600 mt-1">Lengkapi informasi kamar yang akan ditambahkan</p>
    </div>

    <a href="{{route('kamar.index')}}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition">
        <div class="flex gap-2 font-medium">

            <span class="text-sm ">
                Kembali
            </span>
        </div>
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-lg border border-gray-200">
    <form action="{{route('kamar.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="p-6 space-y-6">
            <!-- Nama Kamar -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kamar <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="nama"
                    id="nama"
                    value="{{ old('nama') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4af37] focus:border-transparent @error('nama') border-red-500 @enderror"
                    placeholder="Contoh: Deluxe Suite">
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                    Harga per Malam (Rp) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                    <input
                        type="number"
                        name="harga"
                        id="harga"
                        value="{{ old('harga') }}"
                        required
                        min="0"
                        step="1000"
                        class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4af37] focus:border-transparent @error('harga') border-red-500 @enderror"
                        placeholder="1000000">
                </div>
                @error('harga')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Masukkan harga dalam rupiah tanpa titik atau koma</p>
            </div>

            <!-- Harga -->
            <div>
                <label for="kode_kamar" class="block text-sm font-medium text-gray-700 mb-2">
                    Kode Kamar
                </label>
                <div class="relative">
                    <input
                        type="text"
                        name="kode_kamar"
                        id="kode_kamar"
                        value="{{ old('kode_kamar') }}"
                        required
                        min="0"
                        step="1000"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4af37] focus:border-transparent @error('harga') border-red-500 @enderror"
                        placeholder="301">
                </div>
                @error('harga')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Fasilitas -->
            <div>
                <label for="fasilitas" class="block text-sm font-medium text-gray-700 mb-2">
                    Fasilitas <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="fasilitas"
                    id="fasilitas"
                    rows="5"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4af37] focus:border-transparent @error('fasilitas') border-red-500 @enderror"
                    placeholder="Contoh:&#10;- AC&#10;- TV LED 42 inch&#10;- Wi-Fi gratis&#10;- Kamar mandi dalam&#10;- Mini bar">{{ old('fasilitas') }}</textarea>
                @error('fasilitas')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Pisahkan setiap fasilitas dengan baris baru atau gunakan tanda -</p>
            </div>

            <!-- Gambar Kamar -->
            <div>
                <label for="gambar_kamar" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Kamar <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-4">
                    <!-- File Input -->
                    <label for="gambar_kamar" class="flex-1 cursor-pointer">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#d4af37] transition-colors @error('gambar_kamar') border-red-500 @enderror">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="mt-2">
                                <span class="text-sm text-gray-600">
                                    <span class="text-[#d4af37] font-medium">Klik untuk upload</span> atau drag and drop
                                </span>
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG hingga 2MB</p>
                            </div>
                        </div>
                        <input
                            type="file"
                            name="gambar_kamar"
                            id="gambar_kamar"
                            accept="image/png,image/jpg,image/jpeg"
                            required
                            class="hidden"
                            onchange="previewImage(event)">
                    </label>

                    <!-- Preview Image -->
                    <div id="imagePreview" class="hidden">
                        <div class="w-32 h-32 border border-gray-300 rounded-lg overflow-hidden">
                            <img id="preview" src="" alt="Preview" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
                @error('gambar_kamar')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg flex items-center justify-between">
            <a href="{{ route('kamar.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                Batal
            </a>
            <div class="flex gap-3">
                <button
                    type="reset"
                    class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Reset
                </button>
                <button
                    type="submit"
                    class="px-6 py-2 text-sm font-medium text-white bg-[#d4af37] rounded-lg hover:bg-[#c4a037] focus:outline-none focus:ring-2 focus:ring-[#d4af37] focus:ring-offset-2">
                    Simpan Kamar
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview');
                const previewContainer = document.getElementById('imagePreview');

                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection