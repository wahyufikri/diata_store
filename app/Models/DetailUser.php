<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailUser extends Model
{
    protected $table = 'detail_users';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'user_id',
        'role',
        'no_penampungan_nota',
        'username',
        'nama_lengkap',
        'jenis_kelamin',
        'no_telp',
        'alamat',
        'last_modal_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}


