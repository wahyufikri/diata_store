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
        'tanggal',
        'jumlah_pengeluaran',
        'keterangan',
    ];
}
