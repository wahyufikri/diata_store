<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturnCustomer extends Model
{
    use HasFactory;
    protected $table = 'detail_return_customers';
    protected $fillable = [
        'id_return_customer',
        'id_barang',
        'quantity',
        'harga_satuan',
        'harga_jual',
        'subtotal',
    ];

    public function returnCustomer()
    {
        return $this->belongsTo(ReturnCustomer::class, 'id_return_customer', 'id_return_customer');
    }

        public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
