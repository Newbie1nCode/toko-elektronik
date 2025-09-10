<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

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
        // validasi data pengiriman dan payment
        $request->validate([
            'fullname' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'zipcode' => 'required|string',
            'phone' => 'required|string',
            'payment' => 'required|string',
        ]);

        // Simpan order ke database (opsional, nanti bisa bikin model Order)
        // misalnya:
        // Order::create([...]);

        // Kosongkan cart
        Session::forget('cart');

        return redirect()->route('products.index')->with('success', 'Pembayaran berhasil! Pesanan sedang diproses.');
    }
}
