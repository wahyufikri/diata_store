<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    /** @use HasFactory<\Database\Factories\StokOpnameFactory> */
    use HasFactory;
    protected $table = 'stok_opnames';
    protected $primaryKey = 'id_stok_opname';

    protected $fillable = [
        'id_user',
        'tanggal',
        'status',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'reject_reason',
        'total_nilai_selisih'
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(DetailStokOpname::class, 'id_stok_opname', 'id_stok_opname');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
