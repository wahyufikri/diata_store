<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    use HasFactory;
    protected $table='kategori_barang';
    protected $primaryKey = 'id_kategori_barang';
    protected $fillable = ['kode_kategori_barang','nama_kategori_barang','keterangan'];
    public $timestamps = true;

    //kode untuk generate otomatis kode barang (0001,0002,...,0100,dst.)
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $lastKode = static::max('kode_kategori_barang');
            $nextNumber = $lastKode ? intval($lastKode) + 1 : 1;
            $model->kode_kategori_barang = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }
    // end kode generate otomatis kode barang
}
