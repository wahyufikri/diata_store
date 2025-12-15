<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{ 
    use SoftDeletes;
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'id_kategori_barang',
        'id_satuan',
        'harga_beli',
        'harga_jual',
        'id_kategori_penjualan',
        'persentase_keuntungan',
        'harga_grosir',
        'diskon',
        'tanggal_masuk',
    ];
    public $timestamps = true;

    public function kategoriBarang()
    {
        return $this->belongsTo(KategoriBarang::class, 'id_kategori_barang', 'id_kategori_barang');
    }
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'id_satuan', 'id_satuan');
    }
    public function kategoriPenjualan()
    {
        return $this->belongsTo(KategoriPenjualan::class, 'id_kategori_penjualan', 'id_ktg_penjualan');
    }

    public function detailPembelians()
    {
        return $this->hasMany(DetailPembelian::class, 'id_barang', 'id_barang');
    }
    public function stok()
    {
        return $this->hasMany(Stok::class, 'id_barang', 'id_barang');
    }

}
