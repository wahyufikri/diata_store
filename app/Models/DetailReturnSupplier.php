<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturnSupplier extends Model
{
    /** @use HasFactory<\Database\Factories\DetailReturnSupplierFactory> */
    use HasFactory;
    protected $table = 'detail_return_suppliers'; // sesuaikan nama tabel kamu
    protected $primaryKey = 'id_dtl_return_supplier'; // sesuaikan kalau beda

    protected $fillable = [
        'id_return_supplier',
        'id_barang',
        'qty',
        'harga',
        'subtotal',
    ];
}
