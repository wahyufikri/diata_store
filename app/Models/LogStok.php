<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogStok extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_log_stok';

    protected $fillable = [
        'id_barang',
        'jenis_mutasi',
        'jumlah_mutasi',
        'tanggal_mutasi',
        'status',
        'keterangan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
