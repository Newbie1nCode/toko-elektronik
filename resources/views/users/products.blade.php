<x-users.layout>
    <div class="ml-0 sm:ml-64 lg:ml-72 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between mb-8 gap-4 items-center">
                <h1 class="text-3xl font-bold text-gray-900">🛍️ Our Products</h1>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 w-full">
                        <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($products as $product)
                    <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden border border-gray-100 flex flex-col">

                        <!-- Product Image -->
                        <a href="{{ route('products.show', $product->id) }}" class="block">
                            <div class="aspect-w-16 aspect-h-12 bg-gray-50 relative overflow-hidden">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <div class="w-full h-56 flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                        <span class="text-gray-400 text-sm">No image available</span>
                                    </div>
                                @endif

                                <!-- Stock Badge -->
                                <div class="absolute top-3 left-3 z-10">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->stock > 0 ? '📦 ' . $product->stock . ' available' : '❌ Out of stock' }}
                                    </span>
                                </div>
                            </div>
                        </a>

                        <!-- Product Info -->
                        <div class="p-5 flex flex-col flex-grow justify-between">
                            <div>
                                <a href="{{ route('products.show', $product->id) }}">
                                    <h2 class="text-lg font-bold text-gray-800 line-clamp-2 group-hover:text-blue-600 transition leading-tight">{{ $product->name }}</h2>
                                </a>

                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-lg font-extrabold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Add to Cart Form -->
                            <div class="mt-4">
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg transition-all duration-200 text-sm shadow-sm hover:shadow-md flex items-center justify-center gap-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            <span>Add to Cart</span>
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full py-2.5 bg-gray-300 cursor-not-allowed text-gray-500 font-medium rounded-lg text-sm flex items-center justify-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        <span>Out of Stock</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl">
                        <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="mt-4 text-xl font-semibold text-gray-700">No Products Available</h3>
                        <p class="mt-2 text-gray-500 max-w-md mx-auto">We're updating our inventory. Check back later!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-users.layout>