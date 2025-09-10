<x-users.layout>
    <div class="max-w-2xl mx-auto p-4">
        <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-96 object-cover mb-4">
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <p class="text-gray-600 mt-2">Stok: {{ $product->stock }}</p>
        <p class="mt-4 font-bold text-xl">Rp {{ number_format($product->price,0,',','.') }}</p>
    </div>
</x-users.layout>
