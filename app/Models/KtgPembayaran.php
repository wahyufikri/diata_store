<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KtgPembayaran extends Model
{
    Use HasFactory;
    protected $table = 'ktg_pembayaran';
    protected $primaryKey = 'id_ktg_pembayaran';
    protected $fillable = ['nama_pembayaran', 'keterangan'];
    public $timestamps = true;
}
