<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ================================================
    // PUBLIC - Bisa diakses semua orang (customer)
    // ================================================

    public function index()
    {
        $products = Product::all();
        return view('product', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('detailproduct', compact('product'));
    }

    public function payment($id)
    {
        $product = Product::findOrFail($id);
        return view('pembayaran', compact('product'));
    }

    // ================================================
    // ADMIN ONLY - Hanya untuk admin yang login
    // (Middleware auth & admin dipasang di routes)
    // ================================================

    public function create()
    {
        return view('tambahproduct');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'informasi_product' => 'required|string',
            'gambar_product' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = new Product();
        $product->nama_product = $request->nama_product;
        $product->harga = $request->harga;
        $product->informasi_product = $request->informasi_product;

        if ($request->hasFile('gambar_product')) {
            $path = $request->file('gambar_product')->store('products', 'public');
            $product->gambar_product = $path;
        }

        $product->save();

        return redirect()->route('product')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('editproduct', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'informasi_product' => 'required|string',
            'gambar_product' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = Product::findOrFail($id);
        $product->nama_product = $request->nama_product;
        $product->harga = $request->harga;
        $product->informasi_product = $request->informasi_product;

        if ($request->hasFile('gambar_product')) {
            if ($product->gambar_product) {
                Storage::disk('public')->delete($product->gambar_product);
            }
            $path = $request->file('gambar_product')->store('products', 'public');
            $product->gambar_product = $path;
        }

        $product->save();

        return redirect()->route('product')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->gambar_product) {
            Storage::disk('public')->delete($product->gambar_product);
        }
        
        $product->delete();

        return redirect()->route('product')->with('success', 'Produk berhasil dihapus!');
    }
}