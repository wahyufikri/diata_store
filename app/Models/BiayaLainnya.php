<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaLainnya extends Model
{
    use HasFactory;

    protected $table = 'biaya_lainnya';
    protected $primaryKey = 'id_lainnya';
    protected $keyType = 'int';// karena primary key bukan "id"
    protected $fillable = ['tanggal', 'keterangan', 'jumlah'];

    public function kasKeluar()
    {
        return $this->hasOne(KasKeluar::class, 'id_cicilan', 'id_cicilan');
    }
}
