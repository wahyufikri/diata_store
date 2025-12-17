<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempDetailPenjualan extends Model
{
    protected $table = 'temp_detail_penjualan';
    protected $primaryKey = 'id_temp_detail';

    protected $fillable = [
        'id_user',
        'cart_key',
        'id_barang',
        'qty',
        'harga_jual',
        'diskon',
        'subtotal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
