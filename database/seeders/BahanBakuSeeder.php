<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Beras', 'satuan' => 'kg', 'stok' => 20, 'ambang_minimum' => 5],
            ['nama' => 'Ayam', 'satuan' => 'kg', 'stok' => 8, 'ambang_minimum' => 3],
            ['nama' => 'Mie Basah', 'satuan' => 'kg', 'stok' => 6, 'ambang_minimum' => 2],
            ['nama' => 'Telur', 'satuan' => 'butir', 'stok' => 40, 'ambang_minimum' => 10],
            ['nama' => 'Minyak Goreng', 'satuan' => 'liter', 'stok' => 1.5, 'ambang_minimum' => 2],
            ['nama' => 'Teh Celup', 'satuan' => 'pcs', 'stok' => 50, 'ambang_minimum' => 15],
            ['nama' => 'Gula Pasir', 'satuan' => 'kg', 'stok' => 4, 'ambang_minimum' => 2],
            ['nama' => 'Es Batu', 'satuan' => 'kg', 'stok' => 10, 'ambang_minimum' => 3],
            ['nama' => 'Tahu', 'satuan' => 'pcs', 'stok' => 12, 'ambang_minimum' => 5],
            ['nama' => 'Tepung Terigu', 'satuan' => 'kg', 'stok' => 3, 'ambang_minimum' => 2],
            ['nama' => 'Kerupuk Mentah', 'satuan' => 'pcs', 'stok' => 20, 'ambang_minimum' => 8],
            ['nama' => 'Jeruk', 'satuan' => 'kg', 'stok' => 1.2, 'ambang_minimum' => 2],
            ['nama' => 'Kopi Bubuk', 'satuan' => 'gram', 'stok' => 400, 'ambang_minimum' => 100],
            ['nama' => 'Air Mineral Botol', 'satuan' => 'pcs', 'stok' => 30, 'ambang_minimum' => 10],
            ['nama' => 'Pisang', 'satuan' => 'kg', 'stok' => 3, 'ambang_minimum' => 1],
        ];

        foreach ($data as $row) {
            BahanBaku::create($row);
        }
    }
}
