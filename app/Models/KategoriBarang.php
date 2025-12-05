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
}
