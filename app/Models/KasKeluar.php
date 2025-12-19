<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasKeluar extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $table = 'kas_keluars';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_cicilan',
        'id_lainnya',
        'tanggal',
        'jumlah_pengeluaran',
        'keterangan',
    ];

    public function cicilan()
    {
        return $this->belongsTo(CicilanPembayaran::class, 'id_cicilan', 'id_cicilan');
    }

    public function biaya_lainnya()
    {
        return $this->belongsTo(BiayaLainnya::class, 'id_lainnya', 'id_lainnya');
    }
}
