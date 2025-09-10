<x-admin.layout>
    <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6">

        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-800 mb-2">Upload Produk Anda</h1>
            <p class="text-gray-500">Pilih gambar produk, lalu isi nama dan harga</p>
        </div>

        <!-- Form Upload -->
        <form 
            action="{{ route('admin.products.store') }}" 
            method="POST" 
            enctype="multipart/form-data"
            class="w-full max-w-md space-y-6 bg-white p-6 rounded-xl shadow-md border border-gray-200">

            @csrf

            <!-- Upload Area -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
                
                <label 
                    for="image-upload" 
                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200 relative overflow-hidden">
                    
                    <!-- Preview -->
                    <img id="preview-image" class="hidden absolute inset-0 w-full h-full object-cover rounded-xl" />
                    
                    <!-- Loading Bar -->
                    <div id="loading-bar" class="hidden absolute bottom-0 left-0 w-0 h-1 bg-blue-500 transition-all duration-500"></div>
                    
                    <!-- Default UI -->
                    <div id="upload-placeholder" class="flex flex-col items-center justify-center">
                        <svg class="w-10 h-10 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="text-sm text-gray-500"><span class="font-medium">Klik untuk pilih gambar</span></p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG, maks. 5MB</p>
                    </div>
                </label>

                <input 
                    id="image-upload" 
                    name="image" 
                    type="file" 
                    accept="image/*" 
                    required
                    class="hidden" />

                @error('image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Produk -->
            <div>
                <label for="product-name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input 
                    type="text" 
                    id="product-name" 
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Contoh: Kaos Polos Premium"
                    required />
            </div>

            <!-- Harga Produk -->
            <div>
                <label for="product-price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                <input 
                    type="number" 
                    id="product-price" 
                    name="price"
                    value="{{ old('price') }}"
                    min="0"
                    step="100"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Contoh: 150000"
                    required />
            </div>
            <div class="mb-4">
                <label for="stock" class="block text-sm font-medium text-gray-700">Stok Produk</label>
                    <input type="number" name="stock" id="stock"class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    value="0" min="0">
            </div>


            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full py-3 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all">
                Upload Produk
            </button>
        </form>
    </div>

    <!-- Script -->
    <script>
        const inputFile = document.getElementById('image-upload');
        const previewImage = document.getElementById('preview-image');
        const loadingBar = document.getElementById('loading-bar');
        const placeholder = document.getElementById('upload-placeholder');

        inputFile.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                // Tampilkan loading bar
                placeholder.classList.add('hidden');
                loadingBar.classList.remove('hidden');
                loadingBar.style.width = "0%";

                setTimeout(() => {
                    loadingBar.style.width = "100%";
                }, 100);

                // Setelah "loading" selesai -> tampilkan gambar
                setTimeout(() => {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                        previewImage.classList.remove('hidden');
                        loadingBar.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }, 1000); // durasi loading palsu
            }
        });
    </script>
</x-admin.layout>
