<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\FinancialReport;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Tampilkan semua order
    public function index()
    {
        $orders = Order::with('user', 'items.product')->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    // Update status order
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $status = $request->input('status');

        $order->update(['status' => $status]);

        // Kalau order selesai → masuk laporan keuangan
        if ($status === 'completed') {
            FinancialReport::create([
                'order_id' => $order->id,
                'amount'   => $order->total,
                'type'     => 'income',
            ]);
        }

        return back()->with('success', 'Status order berhasil diperbarui.');
    }
}
