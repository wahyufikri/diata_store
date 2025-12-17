<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnSupplier extends Model
{
    /** @use HasFactory<\Database\Factories\ReturnSupplierFactory> */
    use HasFactory;
    protected $table = 'return_suppliers';
    protected $primaryKey =  'id_return_supplier';
    protected $fillable = [
        'no_data',
        'id_supplier',
        'tanggal',
        'total',
        'id_user'

    ]; 

    public function supliers(){
        return $this->belongsTo(Suplier::class, 'id_supplier');
    }

    public function details(){
        return $this->hasMany(DetailReturnSupplier::class, 'id_return_supp');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

}
