@extends('layouts.main')

@section('title', 'Tambah Produk - TokoKita')

@section('content')
<!-- Container dengan Background Gambar -->
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 bg-cover bg-center relative flex items-center justify-center" style="background-image: url('{{ asset('images/bg-toko.jpg') }}');">
    
    <!-- Overlay Gelap & Blur agar Form Terbaca Jelas & Kontras -->
    <div class="absolute inset-0 bg-slate-950/75 backdrop-blur-md"></div>

    <div class="max-w-2xl w-full mx-auto relative z-10">
        
        <!-- Header TokoKita (Orange Theme) -->
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-800">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-orange-500/10 text-orange-400 border border-orange-500/20 mb-2">
                    🛍️ TokoKita Seller Center
                </span>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Tambah Produk Baru</h1>
            </div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800/80 hover:bg-slate-700 border border-slate-700 transition duration-200">
                ← Kembali
            </a>
        </div>

        <!-- Form Card Glassmorphism -->
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Nama Produk -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Nama Produk</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="Masukkan nama produk..." 
                           class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition duration-200 text-sm" 
                           required>
                    @error('name')
                        <p class="mt-1 text-xs text-orange-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Kategori Produk</label>
                    <select id="category" 
                            name="category" 
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-800 text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition duration-200 text-sm" 
                            required>
                        <option value="" disabled selected class="bg-slate-950">-- Pilih Kategori --</option>
                        <option value="Sepatu" class="bg-slate-950" {{ old('category') == 'Sepatu' ? 'selected' : '' }}>👟 Sepatu</option>
                        <option value="Pakaian" class="bg-slate-950" {{ old('category') == 'Pakaian' ? 'selected' : '' }}>👕 Pakaian</option>
                        <option value="Aksesoris" class="bg-slate-950" {{ old('category') == 'Aksesoris' ? 'selected' : '' }}>⌚ Aksesoris</option>
                        <option value="Elektronik" class="bg-slate-950" {{ old('category') == 'Elektronik' ? 'selected' : '' }}>📱 Elektronik</option>
                    </select>
                    @error('category')
                        <p class="mt-1 text-xs text-orange-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Grid Harga & Stok -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Harga (Rp)</label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               value="{{ old('price') }}" 
                               placeholder="150000" 
                               class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition duration-200 text-sm" 
                               required>
                        @error('price')
                            <p class="mt-1 text-xs text-orange-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Stok Produk</label>
                        <input type="number" 
                               id="stock" 
                               name="stock" 
                               value="{{ old('stock') }}" 
                               placeholder="10" 
                               class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition duration-200 text-sm" 
                               required>
                        @error('stock')
                            <p class="mt-1 text-xs text-orange-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Upload File Foto Produk & Preview -->
                <div>
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Foto Produk</label>
                    <div class="mt-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-800 hover:border-orange-500 rounded-xl bg-slate-950/80 transition duration-200">
                        
                        <!-- Preview Gambar -->
                        <img id="image-preview" src="#" alt="Preview Foto" class="hidden w-40 h-40 object-cover rounded-xl mb-4 border border-slate-700 shadow-md">
                        
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/*" 
                               onchange="previewImage(event)" 
                               class="w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer cursor-pointer" 
                               required>
                        <p class="mt-2 text-xs text-slate-500">Format: JPG, PNG, WEBP (Maksimal 2MB)</p>
                    </div>
                    @error('image')
                        <p class="mt-1 text-xs text-orange-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Button Submit -->
                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-bold text-white bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 active:scale-[0.99] shadow-lg shadow-orange-950/50 transition duration-200 text-sm tracking-wide">
                        💾 SIMPAN PRODUK TOKOKITA
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<!-- Script Preview Foto Otomatis -->
<script>
    function previewImage(event) {
        const reader = new FileReader();
        const imageField = document.getElementById('image-preview');
        
        reader.onload = function() {
            if (reader.readyState === 2) {
                imageField.src = reader.result;
                imageField.classList.remove('hidden');
            }
        }
        
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection