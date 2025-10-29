<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetPenjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulan_tahun',
        'jumlah_target',
        'product_id',
    ];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }
}
