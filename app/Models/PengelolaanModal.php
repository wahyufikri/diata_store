<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengelolaanModal extends Model
{
    protected $table = 'pengelolaan_modals';
    protected $primaryKey = 'id_modal';
    protected $fillable = [
        'kode_modal',
        'id_user',
        'tanggal',
        'jumlah_modal',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
