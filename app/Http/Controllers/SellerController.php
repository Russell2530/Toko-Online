<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Produk;

class SellerController extends Controller
{
    /**
     * Menampilkan semua produk milik user login (READ)
     */
    public function index()
    {
        $produk = Produk::where('user_id', Auth::id())->get();
        return view('seller.index', compact('produk'));
    }

    /**
     * Menampilkan form tambah produk (CREATE FORM)
     */
    public function create()
    {
        return view('seller.produk.create');
    }

    /**
     * Simpan produk baru ke database (CREATE STORE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
            'gambar' => $gambarPath,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('seller.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit produk (UPDATE FORM)
     */
    public function edit($id)
    {
        $produk = Produk::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('seller.produk.edit', compact('produk'));
    }

    /**
     * Update data produk (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        // Upload gambar baru kalau ada
        $gambarPath = $produk->gambar;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
            'gambar' => $gambarPath,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('seller.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk (DELETE)
     */
    public function destroy($id)
    {
        $produk = Produk::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $produk->delete();

        return redirect()->route('seller.index')->with('success', 'Produk berhasil dihapus!');
    }
}
