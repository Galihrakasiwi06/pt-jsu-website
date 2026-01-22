@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-green-600 hover:text-green-700 inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Produk
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @if(session('failed') && count(session('failed')) > 0)
        <div class="mt-2 ml-7">
            <p class="text-sm font-semibold">Foto yang gagal:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach(session('failed') as $fail)
                <li>{{ $fail['filename'] }}: {{ $fail['error'] }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        @if(session('failed') && count(session('failed')) > 0)
        <div class="mt-2 ml-7">
            <ul class="list-disc list-inside text-sm">
                @foreach(session('failed') as $fail)
                <li>{{ $fail['filename'] }}: {{ $fail['error'] }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Code -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Kode Produk *</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $product->code) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('code') border-red-500 @enderror">
                    @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('name') border-red-500 @enderror">
                    @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Feed Type -->
                <div>
                    <label for="feed_type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Pakan *</label>
                    <input type="text" id="feed_type" name="feed_type" value="{{ old('feed_type', $product->feed_type) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('feed_type') border-red-500 @enderror">
                    @error('feed_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Crude Protein -->
                <div>
                    <label for="crude_protein" class="block text-sm font-medium text-gray-700 mb-2">Protein Kasar *</label>
                    <input type="text" id="crude_protein" name="crude_protein" value="{{ old('crude_protein', $product->crude_protein) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('crude_protein') border-red-500 @enderror">
                    @error('crude_protein')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Target Livestock -->
                <div>
                    <label for="target_livestock" class="block text-sm font-medium text-gray-700 mb-2">Untuk Ternak *</label>
                    <input type="text" id="target_livestock" name="target_livestock" value="{{ old('target_livestock', $product->target_livestock) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('target_livestock') border-red-500 @enderror">
                    @error('target_livestock')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form -->
                <div>
                    <label for="form" class="block text-sm font-medium text-gray-700 mb-2">Bentuk *</label>
                    <input type="text" id="form" name="form" value="{{ old('form', $product->form) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('form') border-red-500 @enderror">
                    @error('form')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga (per kg) *</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('price') border-red-500 @enderror">
                    @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                    <select id="category" name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('category') border-red-500 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $product->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Active -->
            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Produk Aktif</label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-300">
                    Update Produk
                </button>
            </div>
        </form>
    </div>

    <!-- Photo Gallery Section -->
    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Galeri Foto Produk</h3>
        
        <!-- Upload Form -->
        <form action="{{ route('admin.products.photos.store', $product) }}" method="POST" enctype="multipart/form-data" class="mb-6">
            @csrf
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-green-500 transition">
                <input type="file" name="photos[]" id="photos" multiple accept="image/jpeg,image/jpg,image/png,image/gif" class="hidden" onchange="previewImages(event)">
                <label for="photos" class="cursor-pointer">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-2 text-sm text-gray-600">
                        <span class="font-semibold text-green-600">Klik untuk upload</span> atau drag & drop
                    </p>
                    <p class="text-xs text-gray-500 mt-1">JPG, JPEG, PNG, GIF (max 5MB per file)</p>
                    <p class="text-xs text-orange-600 mt-1 font-medium">⚠️ Jangan upload foto yang sama berkali-kali!</p>
                </label>
            </div>
            
            <!-- Preview Area -->
            <div id="preview-area" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 hidden"></div>
            
            <button type="submit" id="upload-btn" class="mt-4 px-6 py-2 bg-black hover:bg-gray-800 text-white rounded-lg transition duration-300 hidden">
                Upload Foto
            </button>
        </form>

        <!-- Existing Photos -->
        @if($product->photos->count() > 0)
        <div class="border-t pt-6">
            <h4 class="text-md font-semibold text-gray-700 mb-4">Foto yang Ada ({{ $product->photos->count() }})</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($product->photos as $photo)
                <div class="relative group">
                    <img src="{{ $photo->thumbnail_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-lg">
                    
                    <!-- Primary Badge -->
                    @if($photo->is_primary)
                    <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">
                        Foto Utama
                    </div>
                    @endif
                    
                    <!-- Action Buttons -->
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center space-x-2">
                        @if(!$photo->is_primary)
                        <form action="{{ route('admin.products.photos.setPrimary', [$product, $photo]) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm rounded transition">
                                Set Utama
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.products.photos.destroy', [$product, $photo]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="mt-2">Belum ada foto untuk produk ini</p>
        </div>
        @endif
    </div>
</div>

<script>
function previewImages(event) {
    const files = event.target.files;
    const previewArea = document.getElementById('preview-area');
    const uploadBtn = document.getElementById('upload-btn');
    
    if (files.length > 0) {
        previewArea.innerHTML = '';
        previewArea.classList.remove('hidden');
        uploadBtn.classList.remove('hidden');
        
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-32 object-cover rounded-lg">
                    <p class="text-xs text-gray-600 mt-1 truncate">${file.name}</p>
                `;
                previewArea.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}
</script>
@endsection
