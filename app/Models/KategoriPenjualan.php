<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPenjualan extends Model
{

        protected $primaryKey = 'id_ktg_penjualan'; 
        protected $table = 'kategori_penjualans';
        protected $fillable = [
        'nama_ktg_penjualan',
        'minimum_stok',
        'stok_wajib',
        'keterangan'
    ];

    /* 
     public function produk()
    {
        return $this->hasMany(Barang::class, 'id_ktg_penjualan','id_ktg_penjualan');
    }
    */

}
