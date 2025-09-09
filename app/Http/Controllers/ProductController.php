<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // tampilkan form upload
    public function create()
    {
        return view('admin.upload');
    }

    // simpan produk
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120', // max 5MB
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',

        ]);

        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('products', $filename, 'public');

        Product::create([
            'image_path' => $path,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupload!');
    }

    // tampilkan semua produk di tabel
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.ed', compact('products'));
    }

    // hapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Storage::disk('public')->delete($product->image_path);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
    public function edit($id){
        $product= Product::findOrFail($id);
        return view('admin.edit',compact('product'));
    }
    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',

        ]);
        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            # code...
            $imagePath = $request->file('image')->store('products','public');
            $product->image = $imagePath;
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();

        return redirect()->route('products.index')->with('succes','product berhasil di edit!!');
    }
}
