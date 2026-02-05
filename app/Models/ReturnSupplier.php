<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnSupplier extends Model
{
    /** @use HasFactory<\Database\Factories\ReturnSupplierFactory> */
    use HasFactory;
    use SoftDeletes;
    protected $table = 'return_suppliers';
    protected $primaryKey =  'id_return_supplier';
    protected $fillable = [
        'no_data',
        'id_supplier',
        'tanggal',
        'total',
        'id_user'

    ];

    public function supplier(){
        return $this->belongsTo(Suplier::class, 'id_supplier', 'id_supplier');
    }

    public function details(){
        return $this->hasMany(DetailReturnSupplier::class, 'id_return_supplier', 'id_return_supplier');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function pembelian()
    {
        return $this->hasOne(Pembelian::class, 'no_nota', 'no_data');
    }

}
