<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class StokController extends Controller
{
    /**
     * Halaman Manajemen Stok Bahan Baku untuk Pemilik Usaha - Gambar 3.4 pada jurnal.
     */
    public function index()
    {
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('stok.index', compact('bahanBakus'));
    }

    /**
     * Mencatat penerimaan barang dari Supplier, menambah jumlah stok bahan baku.
     */
    public function terima(Request $request, BahanBaku $bahanBaku)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ]);

        $bahanBaku->increment('stok', $validated['jumlah']);

        return response()->json([
            'message' => 'Stok '.$bahanBaku->nama.' bertambah '.$validated['jumlah'].' '.$bahanBaku->satuan.'.',
            'stok' => (float) $bahanBaku->fresh()->stok,
            'status' => $bahanBaku->fresh()->status,
        ]);
    }
}
