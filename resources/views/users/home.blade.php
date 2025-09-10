<x-users.layout>
    <div class="min-h-screen bg-gray-100 lg:ml-64">
        <!-- Flat Hero -->
        <section class="bg-blue-500 py-16 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl font-bold text-white tracking-tight mb-2">TokoKu</h1>
                <p class="text-blue-100 mb-6">Produk terbaik. Harga terbaik. Pengiriman cepat.</p>
                <a href="#produk" class="inline-block px-6 py-3 bg-white text-blue-600 text-sm font-medium rounded-full hover:bg-blue-50 transition">Lihat Produk</a>
            </div>
        </section>

        <!-- Search — Flat Style -->
        <div class="max-w-md mx-auto -mt-6 mb-10 px-4">
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" placeholder="Cari produk..." class="w-full py-3 pl-11 pr-4 rounded-full border border-gray-300 bg-white focus:outline-none focus:border-blue-500 text-sm">
            </div>
        </div>

        <!-- Products Grid — Flat Cards -->
        <section id="produk" class="px-4 pb-16">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-2xl font-medium text-gray-800 mb-8 text-center">Produk Kami</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @forelse($products as $product)
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col">
                            <div class="relative h-48 bg-gray-50">
                                @if($product->discount_percent ?? 0 > 0)
                                    <span class="absolute top-3 left-3 z-10 px-2 py-1 bg-red-500 text-white text-xs font-bold rounded">-{{ $product->discount_percent }}%</span>
                                @endif
                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-4 flex flex-col flex-grow">
                                <h3 class="font-medium text-gray-900 line-clamp-2 mb-2 text-sm">{{ $product->name }}</h3>
                                <!-- Flat Rating -->
                                <div class="flex items-center mb-3">
                                    @php
                                        $rating = $product->rating ?? 4.5;
                                        $fullStars = floor($rating);
                                        $hasHalf = fmod($rating, 1) >= 0.5;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @elseif($i == $fullStars + 1 && $hasHalf)
                                            <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><defs><linearGradient id="half"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" fill="url(#half)"/></svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endif
                                    @endfor
                                    <span class="text-xs text-gray-500 ml-1">({{ number_format($rating, 1) }})</span>
                                </div>
                                <!-- Price — Flat Style -->
                                <div class="mt-auto">
                                    <div class="flex items-end gap-2 mb-3">
                                        <span class="text-lg font-bold text-gray-900">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                        @if($product->original_price ?? 0 > $product->price)
                                            <span class="text-sm text-red-500 line-through">Rp{{ number_format($product->original_price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Tambah
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16">
                            <div class="inline-block p-6 bg-white border border-gray-200 rounded-xl">
                                <svg class="h-10 w-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-gray-500 text-sm">Belum ada produk tersedia</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-users.layout>