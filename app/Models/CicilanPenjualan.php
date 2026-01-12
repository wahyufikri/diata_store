<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CicilanPenjualan extends Model
{
    use HasFactory;
    protected $table = 'cicilan_penjualan';
    protected $fillable = [
        'id_penjualan',
        'tanggal_bayar',
        'jumlah_bayar',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah_bayar'  => 'decimal:2',
    ];


    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }
}
