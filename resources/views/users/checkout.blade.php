<x-users.layout>
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5">
                    <h1 class="text-2xl font-extrabold text-white flex items-center">
                        <i class="fas fa-credit-card mr-3"></i>
                        Konfirmasi Checkout
                    </h1>
                </div>

                <div class="p-6 md:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <!-- Ringkasan Pesanan -->
                    <div>
                        <h2 class="text-xl font-bold mb-4">Ringkasan Pesanan</h2>
                        <div class="space-y-4">
                            @foreach($cartItems as $item)
                                <div class="flex gap-4 p-4 bg-gray-50 rounded-lg">
                                    <img src="{{ asset('storage/'.$item['image_path']) }}" class="w-20 h-20 object-cover rounded-md">
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-800">{{ $item['name'] }}</h3>
                                        <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                        <p class="font-semibold text-blue-600 mt-1">Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="bg-gray-50 p-5 rounded-lg mt-4 space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($cartTotal,0,',','.') }}</span>
                            </div>
                            <div class="flex justify-between pt-3 border-t">
                                <span class="text-lg font-bold">Total</span>
                                <span class="text-lg font-bold text-blue-600">Rp {{ number_format($cartTotal,0,',','.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Pengiriman & Pembayaran -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-xl font-bold border-b pb-3">Informasi Pengiriman</h2>
                            <input type="text" name="fullname" class="w-full mt-3 px-4 py-3 border rounded-lg" placeholder="Nama Lengkap">
                            <textarea name="address" class="w-full mt-3 px-4 py-3 border rounded-lg" rows="3" placeholder="Alamat Lengkap"></textarea>
                            <input type="text" name="city" class="w-full mt-3 px-4 py-3 border rounded-lg" placeholder="Kota">
                            <input type="text" name="zipcode" class="w-full mt-3 px-4 py-3 border rounded-lg" placeholder="Kode Pos">
                            <input type="text" name="phone" class="w-full mt-3 px-4 py-3 border rounded-lg" placeholder="No. Telepon">
                        </div>

                        <div>
                            <h2 class="text-xl font-bold border-b pb-3">Metode Pembayaran</h2>
                            <label class="flex items-center mt-3">
                                <input type="radio" name="payment" value="bank" class="mr-2"> Transfer Bank
                            </label>
                            <label class="flex items-center mt-3">
                                <input type="radio" name="payment" value="ewallet" class="mr-2"> E-Wallet
                            </label>
                            <label class="flex items-center mt-3">
                                <input type="radio" name="payment" value="qris" class="mr-2"> QRIS
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-4 px-6 rounded-xl shadow-lg">
                            Bayar Sekarang (Rp {{ number_format($cartTotal,0,',','.') }})
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-users.layout>
