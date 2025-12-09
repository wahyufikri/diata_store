<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengembanganUsaha extends Model
{
    /** @use HasFactory<\Database\Factories\PengembanganUsahaFactory> */
    
    protected $table = 'pengembangan_usahas';
    protected $primaryKey = 'id_ctt';

    use HasFactory;
    protected $fillable = ['tanggal','keterangan','jumlah'];
}
