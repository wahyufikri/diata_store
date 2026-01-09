<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CttKehadiran extends Model
{
    /** @use HasFactory<\Database\Factories\CttKehadiranFactory> */
    use HasFactory;
    protected $table = 'ctt_kehadirans';
    protected $primaryKey = 'id_kehadiran';

    protected $fillable = [
        'id_user',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
