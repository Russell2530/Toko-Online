<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pemesanan::with(['produk', 'user'])->orderBy('id', 'asc')->get();
        return view('seller.pesanan.index', compact('pesanan'));
    }

    public function show($id)
    {
        $pesanan = Pemesanan::with(['produk', 'user'])->findOrFail($id);
        return view('seller.pesanan.show', compact('pesanan'));
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $pesanan = Pemesanan::findOrFail($id);
        $pesanan->status = $request->status;
        $pesanan->save();

        // Langsung balik ke daftar pesanan biar kelihatan update-nya
        return redirect()->route('pesanan.index')
                         ->with('success', 'Status pesanan berhasil diperbarui!');
    }


}