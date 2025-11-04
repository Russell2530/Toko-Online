<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
      public function welcome()
    {
        $produk = Produk::all(); // ambil semua produk dari tabel
        return view('welcome', compact('produk'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua produk aktif dari admin
        $produk = Produk::where('status', 'aktif')->latest()->get();

        // Kirim ke view welcome.blade.php
        return view('welcome', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.produk.create', compact('produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|file|mimes:png,jpg,jpeg,gif',
            'status' => 'required|in:Aktif,Non Aktif',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produk-images', 'public');
            $validatedData['gambar'] = basename($path);
        }

        Produk::create($validatedData);

        return redirect('seller');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function pesan($id)
{
    $produk = Produk::findOrFail($id);
    return view('produk.pemesanan', compact('produk'));
}

}
