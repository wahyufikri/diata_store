<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicilanPembayaran extends Model
{
    protected $table = 'cicilan_pembayaran';
    protected $primaryKey = 'id_cicilan';

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian');
    }
}

