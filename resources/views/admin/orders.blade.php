<x-admin.layout>
    <h1 class="text-2xl font-bold mb-4">Daftar Pesanan</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">User</th>
                <th class="px-4 py-2">Total</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $order->id }}</td>
                <td class="px-4 py-2">{{ $order->user->name }}</td>
                <td class="px-4 py-2">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td class="px-4 py-2">{{ ucfirst($order->status) }}</td>
                <td class="px-4 py-2">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="border rounded p-1">
                            <option value="pending" @selected($order->status==='pending')>Pending</option>
                            <option value="processing" @selected($order->status==='processing')>Processing</option>
                            <option value="shipped" @selected($order->status==='shipped')>Shipped</option>
                            <option value="completed" @selected($order->status==='completed')>Completed</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center p-4">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</x-admin.layout>
