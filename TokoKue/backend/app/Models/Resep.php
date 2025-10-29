<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'bahan_baku_id',
        'takaran',
        'jumlah_bijian',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }
}
