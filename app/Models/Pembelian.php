<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian';

    protected $fillable = [
        'id_user',
        'no_nota',
        'tanggal',
        'id_supplier',
        'diskon',
        'ppn',
    ];

    public function suplier()
    {
        return $this->belongsTo(Suplier::class, 'id_supplier', 'id_supplier');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian', 'id_pembelian');
    }
    
    public function cicilan()
    {
        return $this->hasMany(CicilanPembayaran::class, 'id_pembelian', 'id_pembelian');
    }
}
