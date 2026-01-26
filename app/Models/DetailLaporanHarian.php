<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLaporanHarian extends Model
{
    protected $table = 'detail_laporan_harian';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_laporan',
        'id_ktg_pembayaran',
        'total_penjualan',
    ];

    protected $casts = [
        'total_penjualan' => 'decimal:2',
    ];

    public $timestamps = true;

    public function laporan()
    {
        return $this->belongsTo(LaporanHarianKasir::class, 'id_laporan', 'id_laporan');
    }

    public function ktgPembayaran()
    {
        return $this->belongsTo(KtgPembayaran::class, 'id_ktg_pembayaran', 'id_ktg_pembayaran');
    }
}
