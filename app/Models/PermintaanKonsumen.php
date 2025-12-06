<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanKonsumen extends Model
{
    protected $table = 'permintaan_konsumens';
    protected $primaryKey = 'id_permintaan';

    protected $fillable = [
        'tanggal',
        'nama_barang',
    ];
}
