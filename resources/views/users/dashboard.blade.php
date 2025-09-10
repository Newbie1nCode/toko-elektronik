<x-users.layout>
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-800">Dashboard Pengguna</h1>
            <p class="text-gray-600 mt-2">Kelola akun dan pantau aktivitas belanja Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
            <!-- Profile Card -->
            <!-- Profile Card -->
        <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user text-white text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500 mb-4">{{ $user->email }}</p>
                {{-- <a href="{{ route('profile.edit') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-cog mr-2"></i> Edit Profil
                </a> --}}
            </div>
        </div>

            <!-- Stats Cards -->
            <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-800">24</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-full">
                            <i class="fas fa-truck text-orange-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">Pesanan Aktif</p>
                            <p class="text-2xl font-bold text-gray-800">3</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">Selesai</p>
                            <p class="text-2xl font-bold text-gray-800">21</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-5 border-b">
                <h2 class="text-xl font-bold text-gray-800">Riwayat Pesanan Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pesanan</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <!-- Dummy Data Row 1 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#ORD-2024-001</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">12 Mei 2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">Rp 2.499.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Selesai
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:text-blue-800">
                                <a href="#" class="font-medium">Detail →</a>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 2 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#ORD-2024-002</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5 Mei 2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">Rp 899.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Dikirim
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:text-blue-800">
                                <a href="#" class="font-medium">Lacak →</a>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 3 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#ORD-2024-003</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1 Mei 2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">Rp 1.299.000</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Diproses
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:text-blue-800">
                                <a href="#" class="font-medium">Batalkan</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t text-center">
                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                    Lihat Semua Pesanan <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="#" class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition-shadow border border-gray-100">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-heart text-red-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Wishlist Saya</h3>
                <p class="text-gray-500 text-sm mt-1">Lihat produk favorit Anda</p>
            </a>
            <a href="#" class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition-shadow border border-gray-100">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-tag text-purple-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Kupon Saya</h3>
                <p class="text-gray-500 text-sm mt-1">Kelola kupon diskon</p>
            </a>
            <a href="#" class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition-shadow border border-gray-100">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-headset text-green-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Bantuan & Dukungan</h3>
                <p class="text-gray-500 text-sm mt-1">Hubungi layanan pelanggan</p>
            </a>
        </div>
    </div>
</x-users.layout>