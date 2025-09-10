<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index()
    {
        // Ambil cart dari session
        $cartItems = Session::get('cart', []);
        $cartTotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('users.checkout', compact('cartItems', 'cartTotal'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string',
            'address'  => 'required|string',
            'city'     => 'required|string',
            'zipcode'  => 'required|string',
            'phone'    => 'required|string',
            'payment'  => 'required|string',
        ]);

        // Ambil cart dari session
        $cartItems = Session::get('cart', []);
        if (empty($cartItems)) {
            return redirect()->route('users.products.index')->with('error', 'Keranjang kosong!');
        }

        // Hitung total harga
        $cartTotal = collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Simpan order ke database
        $order = Order::create([
            'user_id'        => auth()->id(), // ambil id user login
            'total'          => $cartTotal,
            'status'         => 'pending',   // pending, processing, completed
            'payment_status' => 'unpaid',    // unpaid, paid
            'shipping_status'=> 'waiting',   // waiting, shipped, delivered
        ]);

        // Simpan order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);

            // Kurangi stok produk
            $product = Product::find($item['product_id']);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        // Kosongkan cart
        Session::forget('cart');

        return redirect()->route('users.products.index')->with('success', 'Pesanan berhasil dibuat dan sedang diproses.');
    }
}
