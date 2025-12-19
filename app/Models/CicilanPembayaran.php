<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicilanPembayaran extends Model
{
    protected $table = 'cicilan_pembayaran';
    protected $primaryKey = 'id_cicilan';

    protected $fillable = [
        'id_pembelian',
        'tanggal_bayar',
        'jumlah_bayar',
        'keterangan',
    ];

    public function pembelian()
    {
        return $this->belongsTo(\App\Models\Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function kasKeluar()
    {
        return $this->hasOne(KasKeluar::class, 'id_cicilan', 'id_cicilan');
    }
    
}
