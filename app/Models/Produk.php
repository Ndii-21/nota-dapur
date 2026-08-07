<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['kategori_id', 'nama', 'harga'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function resep()
    {
        return $this->hasMany(Resep::class);
    }
}
