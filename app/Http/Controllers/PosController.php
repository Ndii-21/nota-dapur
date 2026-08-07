<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Halaman input transaksi penjualan (POS) untuk Kasir - Gambar 3.2 pada jurnal.
     */
    public function index()
    {
        $kategoris = Kategori::with(['produks' => fn ($q) => $q->orderBy('nama')])->orderBy('nama')->get();

        return view('pos.index', compact('kategoris'));
    }

    /**
     * Menyimpan satu nota transaksi beserta detail item, lalu memicu
     * pengurangan stok bahan baku sesuai resep produk terjual (DFD Level 0).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:produks,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $transaksi = DB::transaction(function () use ($validated, $request) {
            $total = 0;
            $produkIds = collect($validated['items'])->pluck('produk_id');
            $produks = Produk::with('resep')->whereIn('id', $produkIds)->get()->keyBy('id');

            $transaksi = Transaksi::create([
                'user_id' => $request->user()->id,
                'total' => 0,
            ]);

            foreach ($validated['items'] as $item) {
                $produk = $produks[$item['produk_id']];
                $subtotal = $produk->harga * $item['qty'];
                $total += $subtotal;

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produk->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                foreach ($produk->resep as $resep) {
                    $bahan = BahanBaku::where('id', $resep->bahan_baku_id)->lockForUpdate()->first();
                    if ($bahan) {
                        $pemakaian = $resep->jumlah_dibutuhkan * $item['qty'];
                        $bahan->stok = max(0, $bahan->stok - $pemakaian);
                        $bahan->save();
                    }
                }
            }

            $transaksi->update(['total' => $total]);

            return $transaksi->load('detailTransaksis.produk');
        });

        return response()->json([
            'message' => 'Transaksi disimpan.',
            'transaksi' => [
                'id' => $transaksi->id,
                'total' => (float) $transaksi->total,
                'waktu' => $transaksi->created_at->format('d M Y H:i:s'),
            ],
        ]);
    }
}
