<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Pastikan Model dimuat

class AdminProductController extends Controller
{
    public function index()
    {
        // Mengambil data produk asli dari database SQLite
        $products = Product::latest()->get();

        // Mengarah ke resources/views/admin/dashboard.blade.php
        return view('admin.dashboard', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi input dari form modal
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'foto' => 'required|url',
        ]);

        // Simpan data ke database
        Product::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'foto' => $request->foto,
            'terjual' => 0,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        // Hapus data dari database
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }
}