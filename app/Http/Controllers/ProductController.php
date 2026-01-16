<?php

namespace App\Http\Controllers;

use App\Models\Product; // Pastikan Model Product di-import
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * MENAMPILKAN DAFTAR PRODUK (INDEX)
     */
    public function index()
    {
        // 1. Ambil semua data dari database urut dari yang terbaru
        $products = Product::latest()->get(); 
        
        // 2. Kirim data ke View 'products.index'
        return view('products.index', compact('products'));
    }

    /**
     * MENAMPILKAN FORM TAMBAH (CREATE)
     * Method ini dipanggil saat tombol "Tambah Produk" diklik
     */
    public function create()
    {
        // Arahkan ke file resources/views/products/create.blade.php
        return view('products.create');
    }

    /**
     * MENYIMPAN DATA BARU (STORE)
     * Method ini dipanggil saat form create disubmit
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kode_barang' => 'required|unique:products',
            'nama_barang' => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|numeric',
            'kategori'    => 'required',
        ]);

        // Simpan ke database
        Product::create($request->all());

        // Kembali ke index dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * MENAMPILKAN FORM EDIT (EDIT)
     * Method ini dipanggil saat tombol "Edit" di tabel diklik
     */
    public function edit($id)
    {
        // Cari produk berdasarkan ID, kalau tidak ketemu error 404
        $product = Product::findOrFail($id);

        // Kirim data produk lama ke view edit
        return view('products.edit', compact('product'));
    }

    /**
     * UPDATE DATA KE DATABASE (UPDATE)
     * Method ini dipanggil saat form edit disubmit
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * MENGHAPUS DATA (DESTROY)
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}