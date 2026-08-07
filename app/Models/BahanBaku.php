<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_bakus';

    protected $fillable = ['nama', 'satuan', 'stok', 'ambang_minimum'];

    protected $casts = [
        'stok' => 'decimal:2',
        'ambang_minimum' => 'decimal:2',
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class);
    }

    /**
     * Status stok: "Menipis" jika berada di bawah ambang minimum, selain itu "Aman".
     * Digunakan pada halaman Manajemen Stok (Gambar 3.4 pada jurnal).
     */
    public function getStatusAttribute(): string
    {
        return $this->stok < $this->ambang_minimum ? 'Menipis' : 'Aman';
    }

    public function isMenipis(): bool
    {
        return $this->stok < $this->ambang_minimum;
    }
}
