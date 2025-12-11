<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{

    //
            
    protected $primaryKey = 'id_supplier'; 

    protected $fillable = [
        'nama_supplier',
        'nama_sales',
        'notelp_sales',
        'alamat',
        'notelp_supplier',
        'noizin_pt',
        'npwp'
    ];
}
