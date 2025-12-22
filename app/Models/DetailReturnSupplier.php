<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturnSupplier extends Model
{
    use HasFactory;

    protected $table = 'data_return_suppliers';
    protected $primaryKey = 'id_dtl_return_supplier';

    protected $fillable = [
        'id_return_supplier',
        'id_barang',
        'qty',      
        'harga',
        'subtotal',
    ];

    public function returnSupplier()
    {
        return $this->belongsTo(ReturnSupplier::class, 'id_return_supplier', 'id_return_supplier');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
