<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $utama = Kategori::where('nama', 'Makanan Utama')->first()->id;
        $minuman = Kategori::where('nama', 'Minuman')->first()->id;
        $camilan = Kategori::where('nama', 'Camilan')->first()->id;

        $data = [
            ['kategori_id' => $utama, 'nama' => 'Nasi Goreng Spesial', 'harga' => 15000],
            ['kategori_id' => $utama, 'nama' => 'Mie Ayam Bakso', 'harga' => 13000],
            ['kategori_id' => $utama, 'nama' => 'Ayam Geprek Sambal Matah', 'harga' => 18000],
            ['kategori_id' => $utama, 'nama' => 'Nasi Kuning Balikpapan', 'harga' => 12000],
            ['kategori_id' => $minuman, 'nama' => 'Es Teh Manis', 'harga' => 5000],
            ['kategori_id' => $minuman, 'nama' => 'Es Jeruk Peras', 'harga' => 7000],
            ['kategori_id' => $minuman, 'nama' => 'Kopi Susu Gula Aren', 'harga' => 10000],
            ['kategori_id' => $minuman, 'nama' => 'Air Mineral', 'harga' => 3000],
            ['kategori_id' => $camilan, 'nama' => 'Tahu Isi Goreng', 'harga' => 5000],
            ['kategori_id' => $camilan, 'nama' => 'Kerupuk Ikan', 'harga' => 3000],
            ['kategori_id' => $camilan, 'nama' => 'Pisang Goreng Cokelat', 'harga' => 8000],
        ];

        foreach ($data as $row) {
            Produk::create($row);
        }
    }
}
