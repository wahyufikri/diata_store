<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyesuaianKasir extends Model
{
    protected $table = 'penyesuaian_kasir';
    protected $fillable = [
        'id_laporan',
        'id_user',
        'nominal',
        'keterangan'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function penyesuaian()
    {
        return $this->hasMany(PenyesuaianKasir::class, 'id_laporan');
    }
}


