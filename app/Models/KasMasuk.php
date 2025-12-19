<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasMasuk extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $table = 'kas_masuks';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_penjualan',
        'tanggal',
        'jumlah_penerimaan',
        'keterangan',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }
}
