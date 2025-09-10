<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // --- Admin ---

    // Form upload admin
    public function create()
    {
        return view('admin.upload');
    }

    // Simpan produk admin
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        $file = $request->file('image');
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('products', $filename, 'public');

        Product::create([
            'image_path' => $path,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupload!');
    }

    // Tabel produk admin
    public function ed()
    {
        $products = Product::latest()->get();
        return view('admin.ed', compact('products'));
    }

    // Edit produk admin
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function index(){
        $products = Product::latest()->get();
        return view(('admin.ed'), compact ('products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image_path);
            $product->image_path = $request->file('image')->store('products','public');
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();

        return redirect()->route('admin.products.index')->with('success','Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Storage::disk('public')->delete($product->image_path);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success','Produk berhasil dihapus!');
    }

    // --- Frontend user ---

    public function showHome()
    {
        $products = Product::latest()->get();
        return view('users.home', compact('products'));
    }

    public function showProduct()
    {
        $products = Product::all();
        return view('users.products', compact('products'));
    }

    public function showDetail($id)
    {
        $product = Product::findOrFail($id);
        return view('users.product-detail', compact('product'));
    }
}
