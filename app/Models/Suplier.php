<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{

    use HasFactory;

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

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class, 'id_supplier', 'id_supplier');
    }
}
