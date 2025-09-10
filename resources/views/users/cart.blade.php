<x-users.layout>
    <div class="ml-0 sm:ml-64 lg:ml-72 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">🛒 My Shopping Cart</h1>
                    <p class="text-gray-600 mt-2">Review your items and proceed to checkout</p>
                </div>
                <a href="{{ route('users.products.index') }}" class="flex items-center text-indigo-600 hover:text-indigo-800 transition-colors">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Continue Shopping
                </a>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-6 pb-3 border-b border-gray-200">Cart Items ({{ count($cartItems) }})</h2>
                        
                        <div class="space-y-5">
                            @forelse($cartItems as $item)
                                <div class="flex flex-col sm:flex-row gap-5 p-4 bg-gray-50 rounded-lg border border-gray-100 hover:bg-gray-50/80 transition-all duration-200">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('storage/'.$item['image_path']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg shadow-sm">
                                    </div>
                                    
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-base font-medium text-gray-900 truncate">{{ $item['name'] }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">Unit Price: Rp {{ number_format($item['price'],0,',','.') }}</p>
                                        
                                        <div class="flex items-center mt-4">
                                            <span class="text-sm font-medium text-gray-700 mr-3">Quantity:</span>
                                            <div class="flex items-center border border-gray-300 rounded-md">
                                                <button class="px-2 py-1 text-gray-600 hover:bg-gray-100 rounded-l-md">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                    </svg>
                                                </button>
                                                <span class="px-3 py-1 text-gray-800 font-medium">{{ $item['quantity'] }}</span>
                                                <button class="px-2 py-1 text-gray-600 hover:bg-gray-100 rounded-r-md">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col items-end justify-between">
                                        <p class="text-lg font-bold text-indigo-700">Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</p>
                                        <form action="{{ route('cart.remove',['product' => $item['product_id']]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex items-center text-sm text-red-500 hover:text-red-700 transition-colors mt-3">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl">
                                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <h3 class="mt-4 text-xl font-semibold text-gray-700">Your cart is empty</h3>
                                    <p class="mt-2 text-gray-500">Add some products to your cart to continue shopping</p>
                                    <a href="{{ route('users.products.index') }}" class="inline-block mt-6 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200">
                                        Browse Products
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                @if(count($cartItems) > 0)
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-6 pb-3 border-b border-gray-200">Order Summary</h2>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($cartTotal,0,',','.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-medium text-green-600">Free</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax</span>
                                <span class="font-medium">Rp 0</span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-4 mt-2 flex justify-between text-lg font-semibold">
                                <span>Total</span>
                                <span class="text-indigo-700">Rp {{ number_format($cartTotal,0,',','.') }}</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout') }}" class="block w-full mt-6 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg text-center transition-all duration-200 shadow-md hover:shadow-lg">
                            Proceed to Checkout
                        </a>
                        
                        <div class="mt-4 text-center text-xs text-gray-500">
                            <p>You won't be charged until the next step</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-users.layout>