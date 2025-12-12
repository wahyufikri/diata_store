<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembayaran extends Model
{
    protected $table = 'detail_pembayaran';
    protected $primaryKey = 'id_dtl_pembayaran';
    protected $fillable = [
        'id_penjualan',
        'id_barang',
        'qty',
        'harga_jual',
        'diskon',
        'subtotal',
    ];
    public $timestamps = true;
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
