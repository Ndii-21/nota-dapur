<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard analisis penjualan untuk Pemilik Usaha - Gambar 3.3 pada jurnal:
     * 4 kartu ringkasan, tren pendapatan 7 hari, kontribusi kategori, notifikasi stok menipis.
     */
    public function index()
    {
        $today = Carbon::today();

        $pendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total');
        $jumlahTransaksi = Transaksi::whereDate('created_at', $today)->count();
        $menuTerjual = DetailTransaksi::whereHas('transaksi', fn ($q) => $q->whereDate('created_at', $today))->sum('qty');

        $bahanMenipis = BahanBaku::whereColumn('stok', '<', 'ambang_minimum')->orderBy('nama')->get();

        $trend = collect(range(6, 0))->map(function ($daysAgo) {
            $tanggal = Carbon::today()->subDays($daysAgo);
            $total = Transaksi::whereDate('created_at', $tanggal)->sum('total');

            return [
                'label' => $tanggal->translatedFormat('D'),
                'tanggal' => $tanggal->toDateString(),
                'total' => (float) $total,
            ];
        });

        $kontribusiKategori = DB::table('detail_transaksis')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->join('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
            ->join('transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->whereDate('transaksis.created_at', $today)
            ->select('kategoris.nama', DB::raw('SUM(detail_transaksis.qty) as total_qty'))
            ->groupBy('kategoris.nama')
            ->get();

        $totalMenu = max(1, $kontribusiKategori->sum('total_qty'));

        return view('dashboard.index', [
            'pendapatanHariIni' => $pendapatanHariIni,
            'jumlahTransaksi' => $jumlahTransaksi,
            'menuTerjual' => $menuTerjual,
            'bahanMenipis' => $bahanMenipis,
            'trend' => $trend,
            'kontribusiKategori' => $kontribusiKategori,
            'totalMenu' => $totalMenu,
        ]);
    }
}
