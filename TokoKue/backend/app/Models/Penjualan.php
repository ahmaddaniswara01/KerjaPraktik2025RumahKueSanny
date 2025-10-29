<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'jumlah',
        'total_harga',
        'product_id',
        'invoice_id',
    ];
    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
