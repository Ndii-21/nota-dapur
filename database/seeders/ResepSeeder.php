<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class ResepSeeder extends Seeder
{
    public function run(): void
    {
        $b = fn (string $nama) => BahanBaku::where('nama', $nama)->first()->id;
        $p = fn (string $nama) => Produk::where('nama', $nama)->first()->id;

        $resep = [
            'Nasi Goreng Spesial' => [['Beras', 0.2], ['Telur', 1], ['Minyak Goreng', 0.05]],
            'Mie Ayam Bakso' => [['Mie Basah', 0.15], ['Ayam', 0.05]],
            'Ayam Geprek Sambal Matah' => [['Ayam', 0.15], ['Minyak Goreng', 0.05]],
            'Nasi Kuning Balikpapan' => [['Beras', 0.2], ['Telur', 1]],
            'Es Teh Manis' => [['Teh Celup', 1], ['Gula Pasir', 0.02], ['Es Batu', 0.1]],
            'Es Jeruk Peras' => [['Jeruk', 0.2], ['Gula Pasir', 0.02], ['Es Batu', 0.1]],
            'Kopi Susu Gula Aren' => [['Kopi Bubuk', 15], ['Gula Pasir', 0.02]],
            'Air Mineral' => [['Air Mineral Botol', 1]],
            'Tahu Isi Goreng' => [['Tahu', 2], ['Tepung Terigu', 0.05], ['Minyak Goreng', 0.02]],
            'Kerupuk Ikan' => [['Kerupuk Mentah', 1], ['Minyak Goreng', 0.01]],
            'Pisang Goreng Cokelat' => [['Pisang', 0.1], ['Tepung Terigu', 0.05], ['Minyak Goreng', 0.03]],
        ];

        foreach ($resep as $namaProduk => $bahanList) {
            foreach ($bahanList as [$namaBahan, $jumlah]) {
                Resep::create([
                    'produk_id' => $p($namaProduk),
                    'bahan_baku_id' => $b($namaBahan),
                    'jumlah_dibutuhkan' => $jumlah,
                ]);
            }
        }
    }
}
