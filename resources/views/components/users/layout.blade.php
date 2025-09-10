<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Store</title>
    @vite('resorces/css/app.css');
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
   <!-- Sidebar (Fixed di kiri layar) -->
<aside class="hidden lg:block w-64 bg-white shadow-lg h-screen fixed top-0 left-0 overflow-y-auto">
    <div class="p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Navigasi Toko</h2>
        <nav class="space-y-2">
            <!-- Home -->
            <a href="/" class="flex items-center p-3 rounded-lg hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition-colors">
                <i class="fas fa-home w-5 h-5 mr-3"></i>
                <span>Halaman Utama</span>
            </a>

            <!-- Products -->
            <a href="/products" class="flex items-center p-3 rounded-lg hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition-colors">
                <i class="fas fa-box w-5 h-5 mr-3"></i>
                <span>Produk</span>
            </a>

            <!-- Cart -->
            <a href="/cart" class="flex items-center p-3 rounded-lg hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition-colors relative">
                <i class="fas fa-shopping-cart w-5 h-5 mr-3"></i>
                <span>Keranjang Belanja</span>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
            </a>

            <!-- Checkout -->
            <a href="/checkout" class="flex items-center p-3 rounded-lg hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition-colors">
                <i class="fas fa-credit-card w-5 h-5 mr-3"></i>
                <span>Checkout</span>
            </a>

            <!-- Dashboard -->
            <a href="{{ route('users.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition-colors">
                <i class="fas fa-user-circle w-5 h-5 mr-3"></i>
                <span>Dasbor Pengguna</span>
            </a>

            <!-- Categories -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Kategori</h3>
                <a href="#" class="block p-2 rounded hover:bg-gray-50 text-gray-600 hover:text-orange-500">Laptop</a>
                <a href="#" class="block p-2 rounded hover:bg-gray-50 text-gray-600 hover:text-orange-500">Smartphone</a>
                <a href="#" class="block p-2 rounded hover:bg-gray-50 text-gray-600 hover:text-orange-500">Audio</a>
                <a href="#" class="block p-2 rounded hover:bg-gray-50 text-gray-600 hover:text-orange-500">TV & Video</a>
            </div>
        </nav>
    </div>
</aside>
    <main>
        {{ $slot }}
    </main>
</body>
</html>