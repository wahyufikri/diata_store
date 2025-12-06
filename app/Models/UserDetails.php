<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
    protected $table = 'detail_users';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'user_id',
        'name_lengkap',
        'jenis_kelamin',
        'no_telp',
        'alamat',
    ];
}
