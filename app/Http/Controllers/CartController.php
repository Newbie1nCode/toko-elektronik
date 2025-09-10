<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Tambah produk ke cart
    public function add(Product $product)
    {
        $cart = Session::get('cart', []);

        // cek apakah produk sudah ada di cart
        if(isset($cart[$product->id])){
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => 1,
                'name' => $product->name,
                'price' => $product->price,
                'image_path' => $product->image_path
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // Hapus produk dari cart
    public function remove($productId)
    {
        $cart = Session::get('cart', []);
        if(isset($cart[$productId])){
            $cart[$productId]['quantity']--;

            if ($cart[$productId]['quantity'] <= 0) {
                # code...
                unset($cart[$productId]);
            }
        }
        Session::put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // Tampilkan cart
    public function index()
    {
        $cartItems = collect(Session::get('cart', []));
        $cartTotal = $cartItems->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('users.cart', compact('cartItems', 'cartTotal'));
    }

    // Checkout page (opsional)
    public function checkout()
    {
        $cartItems = collect(Session::get('cart', []));
        $cartTotal = $cartItems->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('users.checkout', compact('cartItems', 'cartTotal'));
    }
}
