<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataMember extends Model
{
    use HasFactory;
    protected $table = 'member';              
    protected $primaryKey = 'id_member';      
    // public $timestamps = false;               

    protected $fillable = [
        'kode_member',
        'nama_lengkap',
        'no_telp',
        'jenis_kelamin',
        'poin',
        'tanggal_daftar',
    ];
}
