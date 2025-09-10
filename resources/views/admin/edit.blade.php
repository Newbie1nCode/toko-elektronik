<x-admin.layout>
    <div class="max-w-lg mx-auto bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Edit Produk</h1>
            <p class="text-blue-100 text-sm mt-1">Perbarui informasi produk Anda di sini.</p>
        </div>

        <!-- Form Section -->
        <div class="p-6">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div class="mb-5">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk</label>
                    <input 
                        type="text" 
                        id="name"
                        name="name" 
                        value="{{ old('name', $product->name) }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                        placeholder="Masukkan nama produk"
                        required
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="mb-5">
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                        <input 
                            type="number" 
                            id="price"
                            name="price" 
                            value="{{ old('price', $product->price) }}"
                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="0"
                            min="0"
                            required
                        >
                    </div>
                    @error('price')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="mb-5">
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">Stok Tersedia</label>
                    <input 
                        type="number" 
                        id="stock"
                        name="stock" 
                        value="{{ old('stock', $product->stock) }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                        placeholder="0"
                        min="0"
                        required
                    >
                    @error('stock')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Produk (Opsional)</label>
                    
                    <!-- Preview Gambar -->
                    @if($product->image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="Preview Gambar Produk"
                                 class="h-24 w-24 object-cover rounded-lg shadow-sm border">
                        </div>
                    @endif

                    <!-- Input File -->
                    <input 
                        type="file" 
                        name="image"
                        accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition"
                    >
                    <p class="mt-1 text-xs text-gray-500">Ukuran maksimal 2MB. Format: JPG, PNG, WEBP.</p>
                    @error('image')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.products.index') }}" 
                       class="mr-3 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-indigo-600 font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 focus:ring-opacity-50 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 ease-out flex items-center justify-center space-x-2">
                        <span>💾</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin.layout>