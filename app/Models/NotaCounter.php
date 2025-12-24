<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaCounter extends Model
{
    protected $table = 'nota_counter';
    protected $primaryKey = 'id_nota_counter';

    protected $fillable = [
        'user_id',
        'tanggal',
        'counter',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }
}
