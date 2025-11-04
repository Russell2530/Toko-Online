<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create($id)
    {

    }

    public function store(Request $request, $id)
    {
        // dd($request->all());    
        $data = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'nama_pemesan' => 'required|string',
            'alamat' => 'required|string',
            'jumlah' => 'required|integer',
            'kurir' => 'required|in:JNE,J&T,NinjaExpress,SiCepat',
            'metode_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $produk = Produk::where('status', 'aktif')->findOrFail($data['produk_id']);

        $harga = (int)$produk->harga;
        $jumlah = (int)$data['jumlah'];
        $total_harga = $harga * $jumlah;

        DB::transaction(function() use ($request, $produk, $jumlah, $total_harga) {
          pemesanan::create([
                'user_id' => Auth::id(),
                'produk_id' => $produk->id,
                'nama_pemesan' => $request->nama_pemesan,
                'alamat' => $request->alamat,
                'jumlah' => $request->jumlah,
                'kurir' => $request->kurir,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_harga' => $total_harga,
                'status' => 'pending',
            ]);

            $produk->update([
                'stok' => $produk->stok - $jumlah,
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Pemesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::findOrFail($id);

        return view('pemesanan.create', compact('produk'));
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

    public function riwayat()
    {
        $user = Auth::user();

        $riwayat = Pemesanan::with('produk')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pemesanan.riwayat', compact('riwayat'));
    }
}
