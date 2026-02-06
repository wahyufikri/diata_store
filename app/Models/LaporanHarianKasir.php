<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanHarianKasir extends Model
{
    protected $table = 'laporan_harian_kasir';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_user',
        'tanggal',
        'uang_laci',
        'total_konter_cash',
        'total_member',
        'selisih_awal',
        'selisih',
        'keterangan',
        'lainnya',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'uang_laci' => 'decimal:2',
        'total_konter_cash' => 'decimal:2',
        'selisih' => 'decimal:2',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailLaporanHarian::class, 'id_laporan', 'id_laporan');
    }
}
