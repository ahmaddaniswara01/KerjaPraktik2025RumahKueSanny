<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice',
        'tanggal',
        'total_tagihan',
        'status'
    ];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    // public function produks()
    // {
    //     return $this->belongsToMany(Produk::class, 'penjualans', 'invoice_id', 'product_id')
    //                 ->withPivot('jumlah', 'total_harga')
    //                 ->withTimestamps();
    // }
}
